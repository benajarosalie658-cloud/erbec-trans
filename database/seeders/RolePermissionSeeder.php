<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Réinitialiser le cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Créer les permissions
        $permissions = [
            'gérer comptes',
            'publier offres',
            'gérer candidatures',
            'consulter offres',
            'postuler',
            'voir notifications'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // Créer les rôles
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $recruteurRole = Role::create(['name' => 'recruteur', 'guard_name' => 'web']);
        $candidatRole = Role::create(['name' => 'candidat', 'guard_name' => 'web']);

        // Assigner les permissions aux rôles
        $adminRole->givePermissionTo(['gérer comptes', 'voir notifications']);
        $recruteurRole->givePermissionTo(['publier offres', 'gérer candidatures', 'voir notifications']);
        $candidatRole->givePermissionTo(['consulter offres', 'postuler', 'voir notifications']);

        // Assigner les rôles aux utilisateurs existants
        $admin = User::where('email', 'admin@erbec-trans.com')->first();
        if ($admin) {
            $admin->assignRole('admin');
            echo "Rôle admin assigné à " . $admin->email . "\n";
        }

        $recruteur = User::where('email', 'recruteur@erbec-trans.com')->first();
        if ($recruteur) {
            $recruteur->assignRole('recruteur');
            echo "Rôle recruteur assigné à " . $recruteur->email . "\n";
        }

        $candidat = User::where('email', 'candidat@erbec-trans.com')->first();
        if ($candidat) {
            $candidat->assignRole('candidat');
            echo "Rôle candidat assigné à " . $candidat->email . "\n";
        }

        echo "Seeding terminé avec succès!\n";
    }
}