<?php

namespace Tests\Feature;

use App\Enums\SubmissionKind;
use App\Jobs\NotifySchool;
use App\Models\SiteSetting;
use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Mockery;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class SchoolMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_worker_retries_and_keeps_records_when_mail_fails(): void
    {
        config(['workflows.recipients.enquiry' => 'inbox@example.test']);
        $record = Submission::create([
            'kind' => SubmissionKind::Enquiry, 'reference' => 'SYNTHETIC-001', 'request_key' => Str::uuid(),
            'status' => 'received', 'name' => 'Synthetic Personal Name', 'phone' => '0700123456',
            'message' => 'Synthetic private message', 'privacy_notice' => 'Synthetic notice',
        ]);

        Bus::dispatch(new NotifySchool($record->id));
        $this->assertDatabaseHas('jobs', ['queue' => 'school-mail', 'attempts' => 0]);

        Mail::shouldReceive('raw')->once()->andThrow(new \RuntimeException('Synthetic SMTP failure'));

        $args = ['connection' => 'database', '--queue' => 'school-mail', '--once' => true, '--sleep' => 0];
        $this->artisan('queue:work', $args)->assertSuccessful();
        $this->assertDatabaseHas('jobs', ['queue' => 'school-mail', 'attempts' => 1]);
        $this->assertDatabaseHas('submissions', ['id' => $record->id, 'notified_at' => null]);

        $this->travel(61)->seconds();
        Mail::shouldReceive('raw')->once()->with(
            Mockery::on(fn (string $body) => str_contains($body, $record->reference)
                && str_contains($body, '/admin/enquiries?tableAction=view&tableActionRecord='.$record->id)
                && str_contains($body, $record->name) && str_contains($body, $record->message)),
            Mockery::on(function (callable $configure): bool {
                $email = new Email;
                $configure(new Message($email));

                return $email->getTo()[0]->getAddress() === 'inbox@example.test';
            }),
        );

        $this->artisan('queue:work', $args)->assertSuccessful();
        $this->assertDatabaseCount('jobs', 0);
        $this->assertNotNull($record->fresh()->notified_at);
        $this->assertSame(1, DB::table('submissions')->count());
    }

    public function test_staff_failure_does_not_block_or_duplicate_applicant_confirmation(): void
    {
        SiteSetting::findOrFail(1)->update(['admission_recipient' => 'staff@example.test', 'email' => 'office@example.test']);
        $record = Submission::create([
            'kind' => SubmissionKind::Admission, 'reference' => 'SYNTHETIC-002', 'request_key' => Str::uuid(),
            'status' => 'received', 'name' => 'Synthetic Parent', 'phone' => '0700123456',
            'pupil_name' => 'Synthetic Pupil', 'email' => 'applicant@example.test', 'privacy_notice' => 'Synthetic notice',
        ]);
        NotifySchool::prepare($record, SiteSetting::find(1));
        Bus::dispatch(new NotifySchool($record->id));
        $this->assertDatabaseCount('workflow_mails', 2);
        $this->assertDatabaseMissing('workflow_mails', ['recipient' => 'applicant@example.test']);

        $recipient = function (string $expected, ?string $replyTo = null) {
            return Mockery::on(function (callable $configure) use ($expected, $replyTo): bool {
                $email = new Email;
                $configure(new Message($email));

                return $email->getTo()[0]->getAddress() === $expected
                    && ($replyTo === null || $email->getReplyTo()[0]->getAddress() === $replyTo);
            });
        };

        $staffBody = Mockery::on(fn (string $body) => str_contains($body, '/admin/admissions?tableAction=view&tableActionRecord='.$record->id)
            && str_contains($body, $record->name) && ! str_contains($body, $record->pupil_name));
        Mail::shouldReceive('raw')->once()->with($staffBody, $recipient('staff@example.test'))
            ->andThrow(new \RuntimeException('Synthetic mail error'));
        Mail::shouldReceive('raw')->once()->with(
            Mockery::on(fn (string $body) => str_contains($body, 'We received your application')
                && str_contains($body, $record->reference) && ! str_contains($body, $record->pupil_name)),
            $recipient('applicant@example.test', 'office@example.test'),
        );

        $worker = ['connection' => 'database', '--queue' => 'school-mail', '--once' => true, '--sleep' => 0];
        $this->artisan('queue:work', $worker)->assertSuccessful();
        $this->assertDatabaseHas('workflow_mails', ['submission_id' => $record->id, 'purpose' => 'staff', 'status' => 'retrying']);
        $this->assertDatabaseHas('workflow_mails', ['submission_id' => $record->id, 'purpose' => 'applicant', 'status' => 'accepted', 'attempts' => 1]);

        $this->travel(61)->seconds();
        Mail::shouldReceive('raw')->once()->with($staffBody, $recipient('staff@example.test'));
        $this->artisan('queue:work', $worker)->assertSuccessful();
        $this->assertDatabaseHas('workflow_mails', ['submission_id' => $record->id, 'purpose' => 'staff', 'status' => 'accepted', 'attempts' => 2]);
        $this->assertDatabaseHas('workflow_mails', ['submission_id' => $record->id, 'purpose' => 'applicant', 'status' => 'accepted', 'attempts' => 1]);
    }
}
