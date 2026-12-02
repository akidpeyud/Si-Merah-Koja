<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // ========================================================
        // 0. BERSIHKAN TABEL SEBELUM SEEDING
        // ========================================================
        Schema::disableForeignKeyConstraints();

        DB::table('users')->truncate();
        DB::table('redkar_registrations')->truncate();
        DB::table('pemohons')->truncate();

        // Bersihkan cache spatie permission
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Schema::enableForeignKeyConstraints();

        // ========================================================
        // 1. BUAT ROLE & PERMISSION (SPATIE)
        // ========================================================
        $roleNames = ['Super User', 'Sapra', 'Damtan', 'Pencegahan', 'Sekretariat', 'Operator'];
        $roles = [];
        foreach ($roleNames as $name) {
            $roles[$name] = Role::firstOrCreate(['name' => $name]);
        }

        $asnPermissions = ['asn-list', 'asn-create', 'asn-edit', 'asn-delete'];
        foreach ($asnPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Full CRUD: Super User & Sekretariat
        $roles['Super User']->givePermissionTo($asnPermissions);
        $roles['Sekretariat']->givePermissionTo($asnPermissions);

        // Read only: role lainnya
        foreach (['Sapra', 'Damtan', 'Pencegahan', 'Operator'] as $r) {
            $roles[$r]->givePermissionTo('asn-list');
        }

        // ========================================================
        // 2. SEEDER AKUN INTERNAL (PEGAWAI/ADMIN)
        // ========================================================
        $users = [
            // ---------- SUPER USER ----------
            [
                'nama_lengkap'  => 'Bapak Kepala Dinas Damkartan Kota Jambi',
                'email'         => 'mustari.affandi@gmail.com',
                'nomor_pegawai' => '197508161993111001',
                'role'          => 'Super User',
                'password'      => 'Damkar113',
            ],
            [
                'nama_lengkap'  => 'Bapak Sekretaris Damkartan Kota Jambi',
                'email'         => 'kiki1381minarno@gmail.com',
                'nomor_pegawai' => '198110132008011002',
                'role'          => 'Super User',
                'password'      => 'Damkar113',
            ],

            // ---------- SAPRA ----------
            [
                'nama_lengkap'  => 'Robby Pradiansyah',
                'email'         => 'robbypradi@gmail.com',
                'nomor_pegawai' => '199506142024211001',
                'role'          => 'Sapra',
                'password'      => 'Damkar123',
            ],

            // ---------- SEKRETARIAT ----------
            [
                'nama_lengkap'  => 'Diky Sucipto',
                'email'         => 'likemongkey@gmail.com',
                'nomor_pegawai' => '198901292024211007',
                'role'          => 'Sekretariat',
                'password'      => 'Damkar113',
            ],
            [
                'nama_lengkap'  => 'Diky Sucipto',
                'email'         => 'perencanaandamkarkotajambi@gmail.com',
                'nomor_pegawai' => '198901292024211007-2', // sesuaikan dengan opsi yang Anda pilih
                'role'          => 'Sekretariat',
                'password'      => 'Damkar113',
            ],

            // ---------- DAMTAN ----------
            [
                'nama_lengkap'  => 'Rinaldo.SH',
                'email'         => 'mdodystyawan44@gmail.com',
                'nomor_pegawai' => '198103072025211003',
                'role'          => 'Damtan',
                'password'      => 'Pemadam 113#',
            ],
            [
                'nama_lengkap'  => 'Mira Mulyana',
                'email'         => 'srikurnia900@gmail.com',
                'nomor_pegawai' => '198302112024212014',
                'role'          => 'Damtan',
                'password'      => 'Pemadam 113#',
            ],

            // ---------- PENCEGAHAN ----------
            [
                'nama_lengkap'  => 'Teguh Fahrianto',
                'email'         => 'teguhfahriantoekinerja@gmail.com',
                'nomor_pegawai' => '199410222024211009',
                'role'          => 'Pencegahan',
                'password'      => 'Pencegahan113',
            ],
            [
                'nama_lengkap'  => 'Dian Ariansyah',
                'email'         => 'diananalisdamkarjambi@gmail.com',
                'nomor_pegawai' => '198811222024211002',
                'role'          => 'Pencegahan',
                'password'      => 'diananalisdamkarjambi',
            ],
            [
                'nama_lengkap'  => 'Muhamad Yusuf Khanafi',
                'email'         => 'muhamadyusufkhanafi1@gmail.com',
                'nomor_pegawai' => '199806282024211002',
                'role'          => 'Pencegahan',
                'password'      => '#Simerahkoja',
            ],
            [
                'nama_lengkap'  => 'Dwi Anggraini',
                'email'         => 'dwianggr05@gmail.com',
                'nomor_pegawai' => '199701052024212004',
                'role'          => 'Pencegahan',
                'password'      => 'Pencegahan113',
            ],
        ];

        foreach ($users as $data) {
            $user = User::create([
                'nama_lengkap'      => $data['nama_lengkap'],
                'email'             => $data['email'],
                'nomor_pegawai'     => $data['nomor_pegawai'],
                'role'              => $data['role'],
                'email_verified_at' => null,
                'password'          => Hash::make($data['password']),
                'remember_token'    => null,
            ]);

            $user->assignRole($data['role']);
        }
    }
}