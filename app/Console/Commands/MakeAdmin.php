<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('app:make-admin {email : Email of the user to promote or create} {--name= : Name for a new user} {--password= : Password for a new user (prompted when omitted)}')]
#[Description('Grant admin panel access to a user, creating the user when needed')]
class MakeAdmin extends Command
{
    public function handle(): int
    {
        $email = mb_strtolower(trim($this->argument('email')));

        if (Validator::make(['email' => $email], ['email' => 'required|email'])->fails()) {
            $this->components->error("Invalid email address: {$email}");

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->is_admin = true;
            $user->save();

            $this->components->info("{$email} is now an admin.");

            return self::SUCCESS;
        }

        $name = $this->option('name') ?: text('Name', required: true);
        $plainPassword = $this->option('password') ?: password('Password (min. 8 characters)', required: true, validate: fn (string $value) => mb_strlen($value) < 8 ? 'Password must be at least 8 characters.' : null);

        if (mb_strlen($plainPassword) < 8) {
            $this->components->error('Password must be at least 8 characters.');

            return self::FAILURE;
        }

        $user = new User(['name' => $name, 'email' => $email, 'password' => $plainPassword]);
        $user->is_admin = true;
        $user->email_verified_at = now();
        $user->save();

        $this->components->info("Admin {$email} created.");

        return self::SUCCESS;
    }
}
