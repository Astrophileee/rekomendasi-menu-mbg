<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Reset cache roles dan permissions dari Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat Role sesuai project
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'Pengelola Bahan']);
        Role::create(['name' => 'Kepala SPPG']);
        Role::create(['name' => 'CDP']);
        Role::create(['name' => 'ahli gizi']);

        // Buat User (Tanpa phone & address) dan tetapkan Role-nya

        // Akun Admin
        $admin = User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@example.com',
            'password' => bcrypt('password'),
            'jabatan'  => 'Administrator'
        ]);
        $admin->assignRole('admin');

        // Akun Pengelola Bahan
        $pengelolaBahan = User::create([
            'name'     => 'Staf Pengelola Bahan',
            'email'    => 'pengelolabahan@example.com',
            'password' => bcrypt('password'),
            'jabatan'  => 'Staf Gudang/Logistik'
        ]);
        $pengelolaBahan->assignRole('Pengelola Bahan');

        // Akun Kepala SPPG
        $kepalaSPPG = User::create([
            'name'     => 'Bapak Kepala SPPG',
            'email'    => 'kepalasppg@example.com',
            'password' => bcrypt('password'),
            'jabatan'  => 'Kepala Divisi SPPG'
        ]);
        $kepalaSPPG->assignRole('Kepala SPPG');

        // Akun CDP (Chef de Partie)
        $cdp = User::create([
            'name'     => 'Chef de Partie',
            'email'    => 'cdp@example.com',
            'password' => bcrypt('password'),
            'jabatan'  => 'Kepala Dapur'
        ]);
        $cdp->assignRole('CDP');

        // Akun Ahli Gizi
        $ahliGizi = User::create([
            'name'     => 'Staf Ahli Gizi',
            'email'    => 'ahligizi@example.com',
            'password' => bcrypt('password'),
            'jabatan'  => 'Ahli Gizi Klinis'
        ]);
        $ahliGizi->assignRole('ahli gizi');
    }
}
