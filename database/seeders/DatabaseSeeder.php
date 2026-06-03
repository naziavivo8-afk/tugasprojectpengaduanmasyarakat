<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $dataNewAdmin = [
            'nik'   =>'123456',
            'name'  =>'Maman Suparman',
            'jeniskelamin'   =>'Laki-laki',
            'alamat'   =>'Jl.Indonesia Raya',
            'notelepon'  =>'08711111111',
            'role'   =>'Admin',
            'email'  =>'mamanssuparman@gmail.com',
            'password'   => bcrypt('123456')

        ];
        User::create($dataNewAdmin);

    }
}
