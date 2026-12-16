<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

#[Signature('admin:create')]
#[Description('Create a wedding system administrator account')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        $name = $this->ask('Admin Name');

        if (empty(trim($name ?? ''))) {
            $this->error('Name is required.');
            return self::FAILURE;
        }

        $email = $this->ask('Admin Email');

        $validator = Validator::make(
            ['email' => $email],
            ['email' => ['required', 'email', 'max:255']]
        );

        if ($validator->fails()) {
            $this->error('Please enter a valid email address.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('This email already exists. No account was changed.');
            return self::FAILURE;
        }

        $password = $this->secret('Enter Admin Password (minimum 12 characters)');
        $confirmation = $this->secret('Confirm Admin Password');

        if (strlen($password ?? '') < 12) {
            $this->error('Password must be at least 12 characters.');
            return self::FAILURE;
        }

        if ($password !== $confirmation) {
            $this->error('Passwords do not match.');
            return self::FAILURE;
        }

        User::create([
            'name' => trim($name),
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->newLine();
        $this->info('Admin account created successfully!');
        $this->line('Email: ' . $email);
        $this->line('Role: admin');

        return self::SUCCESS;
    }
}
