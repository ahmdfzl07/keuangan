<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create an account for the wedding finance dashboard';

    public function handle(): int
    {
        $name = trim($this->ask('Nama admin'));
        $email = trim($this->ask('Email admin'));

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->components->error('Nama dan alamat email yang valid wajib diisi.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->components->error('Akun dengan email tersebut sudah ada.');

            return self::FAILURE;
        }

        $password = $this->secret('Kata sandi (minimal 12 karakter)');
        $confirmation = $this->secret('Ulangi kata sandi');

        if (! is_string($password) || strlen($password) < 12 || $password !== $confirmation) {
            $this->components->error('Kata sandi harus minimal 12 karakter dan kedua isian harus sama.');

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $this->components->info('Akun admin berhasil dibuat.');

        return self::SUCCESS;
    }
}
