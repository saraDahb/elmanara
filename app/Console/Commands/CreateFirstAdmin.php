<?php

namespace App\Console\Commands;

use App\Enums\RoleName;
use App\Models\AuditEvent;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateFirstAdmin extends Command
{
    protected $signature = 'admin:create-first';

    protected $description = 'Interactively create the first administrator account';

    public function handle(): int
    {
        if (User::query()->whereHas('roles', fn ($query) => $query->where('name', RoleName::Admin->value))->exists()) {
            $this->error('An administrator already exists.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Administrator name'));
        $email = trim((string) $this->ask('Administrator email'));
        $password = (string) $this->secret('Administrator password');
        $passwordConfirmation = (string) $this->secret('Confirm administrator password');

        if (! hash_equals($password, $passwordConfirmation)) {
            $this->error('Password confirmation does not match.');

            return self::FAILURE;
        }

        $validator = Validator::make(
            compact('name', 'email', 'password'),
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
                'password' => ['required', Password::min(12)],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = DB::transaction(function () use ($name, $email, $password): User {
            $role = Role::query()->firstOrCreate(
                ['name' => RoleName::Admin->value],
                ['display_name' => __('roles.admin')],
            );
            $administrator = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);
            $administrator->roles()->attach($role->getKey());

            AuditEvent::query()->create([
                'actor_id' => $administrator->getKey(),
                'actor_type' => 'user',
                'action' => 'admin.bootstrap.created',
                'subject_type' => 'user',
                'subject_id' => (string) $administrator->getKey(),
            ]);

            return $administrator;
        });

        $this->info("First administrator created: {$user->email}. Staff access remains blocked until TOTP is enrolled and verified.");

        return self::SUCCESS;
    }
}
