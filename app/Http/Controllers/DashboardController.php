<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Estatísticas da agenda do usuário logado
        $stats = [
            'total_contacts' => $user->contacts()->count(),
            'pessoal' => $user->contacts()->where('type', 'Pessoal')->count(),
            'trabalho' => $user->contacts()->where('type', 'Trabalho')->count(),
            'outros' => $user->contacts()->where('type', 'Outros')->count(),
        ];

        // Estatísticas gerais, somente para administradores
        if ($user->role === 'admin') {
            $stats['total_users'] = User::count();

            $stats['active_users'] = User::where('active', true)->count();

            $stats['pending_users'] = User::where('active', false)->count();
        }

        return view('dashboard', compact('stats'));
    }
}
