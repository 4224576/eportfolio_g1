<?php

namespace Database\Seeders;

use App\Models\CicloFormativo;
use App\Models\ModuloFormativo;
use App\Models\User;
use Illuminate\Database\Seeder;

class MatriculaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cicloId = CicloFormativo::where('codigo', 'DAPW3')->firstOrFail()->id;
        $modulosPrimero= ModuloFormativo::where('ciclo_formativo_id', $cicloId)->where('curso_escolar', '1º')->pluck('id');

        $modulosSegundo = ModuloFormativo::where('ciclo_formativo_id', $cicloId)->where('curso_escolar', '2º')->pluck('id');

        User::find(1)->modulosMatriculados()->attach($modulosSegundo);

        User::where('id', '>', 1)->get()->each(function (User $user) use ($modulosPrimero) {
            $user->modulosMatriculados()->attach($modulosPrimero);
        });
    }
}    
