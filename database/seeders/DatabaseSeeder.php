<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        // User::factory(10)->create();

       /*  User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]); */
        $this->call([
            UserSeeder::class,
            TareaSeeder::class,
            EvidenciaSeeder::class,
            FamiliaProfesionalSeeder::class,
            CicloFormativoSeeder::class,
            ModuloFormativoSeeder::class,
            MatriculaSeeder::class,
        ]);
        Schema::enableForeignKeyConstraints();
    }
}
