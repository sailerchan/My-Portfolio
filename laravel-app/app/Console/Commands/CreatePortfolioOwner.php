<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreatePortfolioOwner extends Command
{
    protected $signature = 'portfolio:owner {--name= : Owner display name} {--email= : Owner email address}';

    protected $description = 'Create or update the single account allowed to manage portfolio projects';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Owner name', 'Cyril A. Ranoco');
        $email = strtolower($this->option('email') ?: $this->ask('Owner email', config('portfolio.owner_email')));

        if ($email !== strtolower((string) config('portfolio.owner_email'))) {
            $this->components->error('The email must match PORTFOLIO_OWNER_EMAIL in your .env file.');

            return self::FAILURE;
        }

        $password = $this->secret('Set a password for the owner account');
        $this->output->writeln('');
        $confirmation = $this->secret('Confirm the password');

        if ($password === null || $password !== $confirmation || strlen($password) < 8) {
            $this->components->error('Passwords must match and contain at least 8 characters.');

            return self::FAILURE;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ],
        );

        $this->components->info("Portfolio owner account ready for {$email}.");

        return self::SUCCESS;
    }
}
