<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {--name= : The name of the admin} {--email= : The email address of the admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a user that can log in to the admin backend';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->option('name') ?: text('Name', required: true);

        $email = $this->option('email') ?: text(
            'Email address',
            required: true,
            validate: fn (string $value): ?string => filter_var($value, FILTER_VALIDATE_EMAIL) ? null : 'Enter a valid email address.',
        );

        if (User::query()->where('email', $email)->exists()) {
            $this->components->error('A user with that email address already exists.');

            return self::FAILURE;
        }

        $password = password(
            'Password (at least 12 characters)',
            required: true,
            validate: fn (string $value): ?string => mb_strlen($value) >= 12 ? null : 'Use at least 12 characters.',
        );

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $this->components->info("Admin user {$email} created.");

        return self::SUCCESS;
    }
}
