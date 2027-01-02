<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Buat atau perbarui akun admin';

    public function handle(): int
    {
        $name = $this->ask('Nama', 'Khairul Rizki');
        $email = $this->ask('Email');
        $password = $this->secret('Password (minimal 5 karakter)');

        $validator = Validator::make(
            ['email' => $email, 'password' => $password],
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'min:5'],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        // Password otomatis di-hash oleh cast 'hashed' di model User
        User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => $password]
        );

        $this->info('Akun admin siap: ' . $email);

        return self::SUCCESS;
    }
}