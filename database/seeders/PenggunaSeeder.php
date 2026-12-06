<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['name' => 'Administrator',        'email' => 'admin@disdik.test',        'peran' => 'admin'],
            ['name' => 'Petugas Keamanan',     'email' => 'satpam@disdik.test',       'peran' => 'satpam'],
            ['name' => 'Petugas Front Office', 'email' => 'frontoffice@disdik.test',  'peran' => 'front_office'],
            ['name' => 'Pimpinan',             'email' => 'pimpinan@disdik.test',     'peran' => 'pimpinan'],
        ];

        foreach ($akun as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name'     => $data['name'],
                    'peran'    => $data['peran'],
                    'password' => 'password123',
                ]
            );
        }
    }
}