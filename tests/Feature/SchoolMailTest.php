<?php

namespace Tests\Feature;

use App\Enums\SubmissionKind;
use App\Jobs\NotifySchool;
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
                && str_contains($body, '/admin/enquiries/'.$record->id)
                && ! str_contains($body, $record->name) && ! str_contains($body, $record->message)),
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
}
