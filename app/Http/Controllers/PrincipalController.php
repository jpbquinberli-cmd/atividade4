<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrincipalController extends Controller
{
    public function chef()
    {
        // Página da atividade "Missão, Chef"
        return view('chef');
    }

    public function card()
    {
        // Página da atividade "Meu Primeiro Cartão de Visita Online"
        return view('card');
    }

    public function profile()
    {
        // Página da atividade "Meu Primeiro Perfil Online"
        return view('profile');
    }
}
