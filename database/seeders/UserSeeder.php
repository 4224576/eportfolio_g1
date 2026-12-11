<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Ana López',
            'email' => 'ana.lopez@eportfolio.test',
            'password' => Hash::make('ana-secreta'),
        ]);

        User::factory(3)->create();
    }
}
