<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class BuatAdmin extends Command
{
    protected $signature = 'admin:buat';

    protected $description = 'Buat akun admin baru, atau ganti password admin yang sudah ada';

    public function handle(): int
    {
        $data = [
            'email' => strtolower(trim((string) $this->ask('Email admin'))),
            'name' => $this->ask('Nama admin', 'Admin Perpustakaan'),
            'password' => $this->secret('Password (minimal 10 karakter, tidak terlihat saat diketik)'),
            'password_confirmation' => $this->secret('Ulangi password'),
        ];

        $validator = Validator::make($data, [
            'email' => ['required', 'email', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $pesan) {
                $this->error($pesan);
            }

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $data['email']]);

        if ($user->exists && ! $user->isAdmin()) {
            $this->error('Email itu sudah dipakai akun anggota. Pakai email lain.');

            return self::FAILURE;
        }

        $user->forceFill([
            'name' => $data['name'],
            'password' => $data['password'],
            'role' => 'admin',
            'is_active' => true,
            'must_change_password' => false,
        ])->save();

        $this->info("Akun admin {$user->email} siap dipakai.");

        return self::SUCCESS;
    }
}
