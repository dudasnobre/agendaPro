<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        // Busca todos os usuários, exceto o administrador logado
        $users = User::where('id', '!=', Auth::id())->get();

        return view('admin.users', compact('users'));
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        // Inverte o status da conta
        $user->active = ! $user->active;
        $user->save();

        return back()->with(
            'update',
            'Status do usuário atualizado com sucesso!'
        );
    }
}
