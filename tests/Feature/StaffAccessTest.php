<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\Login;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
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
            ->assertSee('Username')
            ->assertDontSee('Email address')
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
        $password = 'x';

        $this->artisan('bagimu:make-admin')
            ->expectsQuestion('Staff name', 'Test Administrator')
            ->expectsQuestion('Username', 'Test-Staff')
            ->expectsQuestion('Password', $password)
            ->expectsQuestion('Confirm password', $password)
            ->assertSuccessful();

        $user = User::query()->where('username', 'test-staff')->sole();
        $this->assertTrue($user->is_admin);
        $this->assertNull($user->email);
        $this->assertTrue(Hash::check($password, $user->password));

        $this->artisan('bagimu:make-admin')
            ->expectsQuestion('Staff name', 'Duplicate Administrator')
            ->expectsQuestion('Username', 'test-staff')
            ->assertFailed();
    }

    public function test_staff_can_sign_in_by_username_with_a_long_password(): void
    {
        $this->withoutVite();
        $password = str_repeat('abc', 60);
        $user = User::factory()->create(['username' => 'long-password', 'email' => null, 'password' => $password]);
        $user->forceFill(['is_admin' => true])->save();

        Livewire::test(Login::class)
            ->fillForm(['username' => 'LONG-PASSWORD', 'password' => $password])
            ->call('authenticate')
            ->assertHasNoErrors();

        $this->assertAuthenticatedAs($user);
    }

    public function test_staff_can_sign_in_with_an_existing_bcrypt_password(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();
        User::query()->whereKey($user->id)->update([
            'username' => 'staff-'.$user->id,
            'password' => Hash::driver('bcrypt')->make('legacy-password'),
            'is_admin' => true,
        ]);

        Livewire::test(Login::class)
            ->fillForm(['username' => 'staff-'.$user->id, 'password' => 'legacy-password'])
            ->call('authenticate')
            ->assertHasNoErrors();

        $this->assertAuthenticatedAs($user);
        $this->assertStringStartsWith('$argon2id$', $user->fresh()->password);
    }
}
