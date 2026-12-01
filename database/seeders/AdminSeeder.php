<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name'     => 'Administrator',
            'email'    => 'admin@sdn.com',
            'password' => Hash::make('admin123'), // password
            'role'     => 'admin',               // penting!
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
