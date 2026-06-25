<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Créer les rôles avec guard_name
        DB::table('roles')->insert([
            ['name' => 'admin', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'recruteur', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'candidat', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Créer un admin
        DB::table('users')->insert([
            'name' => 'Administrateur',
            'email' => 'admin@erbec-trans.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Donner le rôle admin au premier utilisateur (ID 1)
        $adminRoleId = DB::table('roles')->where('name', 'admin')->first()->id;
        DB::table('model_has_roles')->insert([
            'role_id' => $adminRoleId,
            'model_id' => 1,
            'model_type' => 'App\\Models\\User',
        ]);
    }
}