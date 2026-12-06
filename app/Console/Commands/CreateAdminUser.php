<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

#[Signature('app:create-admin-user')]
#[Description('Buat akun administrator Onigirilin')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        $validator = Validator::make([
            'name' => trim((string) $this->ask('Nama admin')),
            'email' => Str::lower(trim((string) $this->ask('Email'))),
            'password' => $this->secret('Password (minimal 12 karakter)'),
            'password_confirmation' => $this->secret('Ulangi password'),
        ], [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create($validator->validated() + ['role' => 'admin']);
        $this->info('Akun admin berhasil dibuat.');

        return self::SUCCESS;
    }
}
