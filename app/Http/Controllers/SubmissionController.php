<?php

namespace App\Http\Controllers;

use App\Enums\SubmissionKind;
use App\Jobs\NotifySchool;
use App\Models\Intake;
use App\Models\IntakeClass;
use App\Models\SiteSetting;
use App\Models\Submission;
use App\Models\Vacancy;
use App\Support\PublicForms;
use App\Support\Site;
use App\Support\SubmissionFields;
use App\Support\Turnstile;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SubmissionController extends Controller
{
    public function admission(Request $request): Response
    {
        $notice = PublicForms::notice(Site::settings());
        $intakes = $notice === null ? collect() : Site::openIntakes();

        return $this->render('admission', config('site.pages.admissions-apply'), [
            'notice' => $notice,
            'intakes' => $intakes,
            'selectedClass' => $request->integer('class'),
            'token' => $notice === null ? null : PublicForms::issue($request, SubmissionKind::Admission, $notice),
        ]);
    }

    public function submitAdmission(Request $request): Response|RedirectResponse
    {
        $notice = $this->currentNotice();
        $sealed = $request->input('review_identifiers');
        if (is_string($sealed) && strlen($sealed) <= 2000) {
            try {
                [$token, $identifiers] = json_decode(Crypt::decryptString($sealed), true, flags: JSON_THROW_ON_ERROR);
                abort_unless($token === $request->input('submission_token'), 419);
                $request->merge(Arr::only($identifiers, SubmissionFields::IDENTIFIERS));
            } catch (DecryptException|\JsonException) {
                abort(419, 'The review has expired. Restart the application.');
            }
        }
        $data = $request->validate([
            ...$this->contactRules(emailRequired: true),
            'selection' => ['required', 'integer', 'min:1'],
            ...SubmissionFields::rules(SubmissionKind::Admission),
            'guardian_declaration' => ['accepted'],
            'intent' => ['required', Rule::in(['review', 'submit', 'edit'])],
        ]);
        $kind = SubmissionKind::Admission;
        $key = PublicForms::verify($request, $kind, $notice);
        $existing = Submission::withTrashed()->where('request_key', $key)->first();
        if ($existing !== null) {
            return $this->confirm($request, $existing);
        }

        if ($data['intent'] === 'edit') {
            return redirect()->route('admissions-apply', status: 303)->withInput(Arr::except($data, ['intent', 'submission_token', ...SubmissionFields::IDENTIFIERS]));
        }

        $selected = (int) $data['selection'];
        if ($data['intent'] === 'review') {
            $class = $this->eligibleClass($selected);

            return $this->render('admission-review', config('site.pages.admissions-apply'), [
                'data' => Arr::except($data, SubmissionFields::IDENTIFIERS),
                'reviewIdentifiers' => Crypt::encryptString(json_encode([
                    $data['submission_token'], Arr::only($data, SubmissionFields::IDENTIFIERS),
                ], JSON_THROW_ON_ERROR)),
                'profile' => Arr::only($data, array_keys(SubmissionFields::fields($kind))),
                'class' => $class,
                'token' => $request->input('submission_token'),
            ]);
        }

        return $this->store($request, $kind, $key, $notice, function () use ($data, $selected, $kind): array {
            $class = $this->eligibleClass($selected, lock: true);

            return [
                ...Arr::only($data, ['name', 'phone', 'email']),
                'pupil_name' => $data['first_name'].' '.$data['surname'],
                'profile' => Arr::only($data, array_keys(SubmissionFields::fields($kind))),
                'intake_class_id' => $class->id,
                'intake_label' => $class->intake->title(),
                'class_label' => $class->name,
            ];
        });
    }

    public function recruitment(Request $request, string $slug): Response
    {
        $vacancy = Vacancy::open()->whereSlug($slug)->firstOrFail();
        $notice = PublicForms::notice(Site::settings());

        return $this->render('recruitment', [
            'title' => 'Apply for '.$vacancy->title,
            'description' => 'Apply to teach at Bagimu Pre and Primary School.',
            'path' => "/careers/$slug/apply",
            'parent' => 'careers',
            'ready' => false,
        ], [
            'vacancy' => $vacancy,
            'notice' => $notice,
            'token' => $notice === null ? null : PublicForms::issue($request, SubmissionKind::Recruitment, $notice, $vacancy->id),
        ]);
    }

    public function submitRecruitment(Request $request, string $slug): RedirectResponse
    {
        $vacancy = Vacancy::whereSlug($slug)->firstOrFail();
        $kind = SubmissionKind::Recruitment;
        $notice = $this->currentNotice();
        $key = PublicForms::verify($request, $kind, $notice, $vacancy->id);
        $existing = Submission::withTrashed()->where('request_key', $key)->first();
        if ($existing !== null) {
            return $this->confirm($request, $existing);
        }

        $data = $request->validate([
            ...$this->contactRules(emailRequired: true),
            ...SubmissionFields::rules(SubmissionKind::Recruitment),
            'cv' => ['required', File::types(['pdf'])->max('5mb'), 'extensions:pdf'],
        ]);

        return $this->store($request, $kind, $key, $notice, function () use ($data, $vacancy): array {
            $current = Vacancy::open()->lockForUpdate()->find($vacancy->id);

            if ($current === null || ! $current->closes_at->isFuture()) {
                throw ValidationException::withMessages(['vacancy' => 'This vacancy has closed.']);
            }

            return [
                ...Arr::only($data, ['name', 'phone', 'email']),
                'profile' => Arr::only($data, array_keys(SubmissionFields::fields(SubmissionKind::Recruitment))),
                'vacancy_id' => $current->id,
                'vacancy_title' => $current->title,
            ];
        });
    }

    public function submitEnquiry(Request $request): RedirectResponse
    {
        $notice = $this->currentNotice();
        $data = $request->validate([
            ...Arr::except($this->contactRules(), 'privacy'),
            'enquiry_type' => ['required', Rule::in(['general', 'visit'])],
            'message' => ['required', 'string', 'max:2000'],
        ]);
        $kind = SubmissionKind::Enquiry;
        $key = PublicForms::verify($request, $kind, $notice);

        return $this->store($request, $kind, $key, $notice, fn (): array => Arr::only($data, [
            'name', 'phone', 'email', 'enquiry_type', 'message',
        ]));
    }

    public function receipt(Request $request): Response
    {
        $receipt = $request->session()->get('school_receipt');
        abort_unless(is_array($receipt) && $receipt['expires'] > now()->timestamp, 404);

        return $this->render('receipt', [
            'title' => 'Submission received',
            'description' => 'Confirmation from Bagimu Pre and Primary School.',
            'path' => '/submission/received',
            'header_over_hero' => ($receipt['kind'] ?? null) !== SubmissionKind::Admission->value,
            'ready' => false,
        ], compact('receipt'));
    }

    public function cv(int $submission): StreamedResponse
    {
        Gate::authorize('downloadCv', Submission::class);
        $record = Submission::where('kind', SubmissionKind::Recruitment->value)->findOrFail($submission);
        $disk = Storage::disk('local');
        abort_unless($record->cv_path && $disk->exists($record->cv_path), 404);

        return $disk->download($record->cv_path, $record->reference.'-cv.pdf', [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function currentNotice(): string
    {
        $notice = PublicForms::notice(Site::settings());
        abort_if($notice === null, 403, 'Online submissions are unavailable.');

        return $notice;
    }

    private function eligibleClass(int $id, bool $lock = false): IntakeClass
    {
        $class = IntakeClass::query()->where('available', true)->when($lock, fn ($query) => $query->lockForUpdate())->find($id);
        $intake = $class === null ? null : Intake::open()->when($lock, fn ($query) => $query->lockForUpdate())->find($class->intake_id);

        if ($intake === null || ! $intake->closes_at->isFuture()) {
            throw ValidationException::withMessages(['selection' => 'This class or intake is no longer open. Choose an available class.']);
        }

        return $class->setRelation('intake', $intake);
    }

    private function contactRules(bool $emailRequired = false): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9 ()-]{6,29}$/', function ($attribute, $value, $fail): void {
                if (strlen(preg_replace('/\D/', '', $value)) < 7) {
                    $fail('Enter a valid phone number.');
                }
            }],
            'email' => [$emailRequired ? 'required' : 'nullable', 'email', 'max:254'],
            'privacy' => ['accepted'],
            'submission_token' => ['required', 'string', 'max:1000'],
        ];
    }

    private function store(Request $request, SubmissionKind $kind, string $key, string $notice, callable $details): RedirectResponse
    {
        $existing = Submission::withTrashed()->where('request_key', $key)->first();
        if ($existing !== null) {
            return $this->confirm($request, $existing);
        }

        Turnstile::verify($request, $kind->value);

        $path = null;
        try {
            $submission = DB::transaction(function () use ($request, $kind, $key, $notice, $details, &$path): Submission {
                // Lock the approval record so a concurrent withdrawal takes effect before a new submission.
                $settings = SiteSetting::query()->lockForUpdate()->find(1);
                if (PublicForms::notice($settings) !== $notice) {
                    throw ValidationException::withMessages(['submission_token' => 'The privacy notice changed. Review the new notice before continuing.']);
                }

                $existing = Submission::withTrashed()->where('request_key', $key)->first();
                if ($existing !== null) {
                    return $existing;
                }

                $data = $details();
                if ($kind === SubmissionKind::Recruitment) {
                    $path = $request->file('cv')->store('teacher-cvs', 'local');
                    abort_unless(is_string($path) && $path !== '', 503, 'The CV could not be stored. Please try again.');
                }

                $submission = Submission::create([
                    ...$data,
                    'kind' => $kind,
                    'reference' => strtoupper(substr($kind->value, 0, 1).'-'.Str::random(18)),
                    'request_key' => $key,
                    'status' => 'received',
                    'cv_path' => $path,
                    'privacy_notice' => $notice,
                ]);
                $submission->events()->create(['to_status' => 'received']);

                NotifySchool::prepare($submission, $settings);

                // The database queue shares the app connection. The job becomes visible on commit.
                Bus::dispatch(new NotifySchool($submission->id));

                return $submission;
            });
        } catch (Throwable $exception) {
            if (is_string($path) && $path !== '') {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        }

        return $this->confirm($request, $submission);
    }

    private function confirm(Request $request, Submission $submission): RedirectResponse
    {
        abort_if($submission->trashed(), 410, 'This submission is no longer available.');

        $request->session()->put('school_receipt', [
            'reference' => $submission->reference,
            'kind' => $submission->kind->value,
            'expires' => now()->addMinutes(30)->timestamp,
        ]);

        return redirect()->route('submission.received', status: 303);
    }

    private function render(string $view, array $page, array $data = []): Response
    {
        return response()->view('pages.forms.'.$view, ['page' => $page, ...$data], 200, [
            'Cache-Control' => 'private, no-store',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
