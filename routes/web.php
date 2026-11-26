
<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Página inicial
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'active'])
    ->name('dashboard');

// Rotas para usuários autenticados e ativos
Route::middleware(['auth', 'active'])->group(function () {

    // Perfil do usuário
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Exportar agenda em PDF
    Route::get('/contacts/export/pdf', [ContactController::class, 'exportPdf'])
        ->name('contacts.pdf');

    // CRUD completo de contatos
    Route::resource('contacts', ContactController::class);

});

// Rotas exclusivas do administrador
Route::middleware(['auth', 'active', 'is_admin'])->group(function () {

    // Gerenciamento de usuários
    Route::get('/admin/users', [AdminController::class, 'index'])
        ->name('admin.users');

    // Ativar ou desativar usuários
    Route::patch('/admin/users/{user}/toggle', [AdminController::class, 'toggleStatus'])
        ->name('admin.users.toggle');

});

// Rotas de autenticação do Laravel Breeze
require __DIR__.'/auth.php';
