<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthenticationController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');

Route::get('/produtos/{id}', [ProdutoController::class, 'show'])->name('produtos.show');

Route::get('/sobre', [HomeController::class, 'sobre'])->name('sobre');

Route::get('/login', [AuthenticationController::class, 'LoginForm'])->name('login');

Route::get('/cadastro', [AuthenticationController::class, 'RegistrationForm'])->name('cadastro');

// adm
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthenticationController::class, 'adminLogin'])->name('admin.login');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/clientes', [AdminController::class, 'clientesIndex'])->name('admin.clientes.index');
    Route::get('/clientes/{id}', [AdminController::class, 'clientesShow'])->name('admin.clientes.show');
    Route::post('/clientes', [AdminController::class, 'clientesStore'])->name('admin.clientes.store');
    Route::put('/clientes/{id}', [AdminController::class, 'clientesUpdate'])->name('admin.clientes.update');
    Route::delete('/clientes/{id}', [AdminController::class, 'clientesDestroy'])->name('admin.clientes.destroy');
});

route::fallback(function(){
    echo  'A rota acessada não existe. <a href=" '.route('home'). ' "> clique aqui<a/> para ir para página inicial'; 
});


