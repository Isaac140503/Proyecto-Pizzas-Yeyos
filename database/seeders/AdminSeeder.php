<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /** Crea (o promueve) al administrador con ADMIN_EMAIL / ADMIN_PASSWORD del .env. */
    public function run(): void
    {
        $user = User::firstOrNew(['email' => config('yeyos.admin_email')]);

        if (! $user->exists) {
            $user->name = 'Administrador';
            $user->password = config('yeyos.admin_password'); // se cifra automaticamente
        }

        $user->is_admin = true;
        $user->save();
    }
}
