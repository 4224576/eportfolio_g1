<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, ?int $id = null): View
    {
        if($id !== null) {
            $usuario = User::with('modulosMatriculados')->findOrFail($id);
        } else {
            $usuario = $request->user()?->load('modulosMatriculados');
        }

        return view('perfil', ['id' => $id, 'usuario' => $usuario]);
    }
}
