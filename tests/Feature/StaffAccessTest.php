<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_sign_in_is_branded_and_admin_access_is_explicit(): void
    {
        $this->withoutVite();
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('School staff')
            ->assertSee('Back to the school website')
            ->assertDontSee('Inter Variable')
            ->assertDontSee('/fonts/filament/');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertForbidden();
        $user->forceFill(['is_admin' => true])->save();
        $this->actingAs($user)->get('/admin')->assertOk();
    }

    public function test_staff_provisioning_hashes_the_password_and_refuses_an_existing_account(): void
    {
        $password = 'a-local-test-password';

        $this->artisan('bagimu:make-admin')
            ->expectsQuestion('Staff name', 'Test Administrator')
            ->expectsQuestion('Email address', 'Staff@Example.test')
            ->expectsQuestion('Password (at least 12 characters)', $password)
            ->expectsQuestion('Confirm password', $password)
            ->assertSuccessful();

        $user = User::query()->where('email', 'staff@example.test')->sole();
        $this->assertTrue($user->is_admin);
        $this->assertTrue(Hash::check($password, $user->password));

        $this->artisan('bagimu:make-admin')
            ->expectsQuestion('Staff name', 'Duplicate Administrator')
            ->expectsQuestion('Email address', 'staff@example.test')
            ->assertFailed();
    }
}
