<?php

namespace App\Console\Commands;

use App\Enums\StaffRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class MakeAdmin extends Command
{
    protected $signature = 'bagimu:make-admin {--role=admin : admin, admissions, recruiter, or editor}';

    protected $description = 'Create an authorised staff account for the Bagimu panel';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Run this command in an interactive terminal.');

            return self::FAILURE;
        }

        $role = (string) $this->option('role');
        if ($role !== 'admin' && StaffRole::tryFrom($role) === null) {
            $this->error('Choose admin, admissions, recruiter, or editor.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Staff name'));
        $username = Str::lower(trim((string) $this->ask('Username')));
        $identity = Validator::make(compact('name', 'username'), [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'ascii', 'alpha_dash', 'max:64', 'unique:users,username'],
        ]);

        if ($identity->fails()) {
            $this->error($identity->errors()->first());

            return self::FAILURE;
        }

        $password = $this->secret('Password');
        if (! is_string($password) || trim($password) === '') {
            $this->error('Enter a password.');

            return self::FAILURE;
        }

        if (str_contains($password, "\0") || $password !== $this->secret('Confirm password')) {
            $this->error('Enter matching passwords without null bytes.');

            return self::FAILURE;
        }

        $user = new User(compact('name', 'username', 'password'));
        $user->is_admin = $role === 'admin';
        $user->staff_role = StaffRole::tryFrom($role);

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            $this->error('An account with this username already exists.');

            return self::FAILURE;
        }

        $this->info('Staff account created. Sign in at /admin/login.');

        return self::SUCCESS;
    }
}
