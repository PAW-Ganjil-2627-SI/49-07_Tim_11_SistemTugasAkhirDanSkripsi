<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) { 
            return; 
        }

        $admin = User::query()->firstOrNew(['email' => 'admin@mail.com']); 
        $admin->fill([
            'name' => 'Administrator',
            'password' => Hash::make('password'), 
        ]);
        $admin->role = 'admin'; 
        $admin->email_verified_at ??= now();
        $admin->save();

        $petugas = User::query()->firstOrNew(['email' => 'petugas@mail.com']); 
        $petugas->fill([
            'name' => 'Petugas Kampus',
            'password' => Hash::make('password'), 
        ]);
        $petugas->role = 'petugas'; 
        $petugas->email_verified_at ??= now();
        $petugas->save();
    }
}