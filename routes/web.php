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

// Rotas de cadastro usando AdminController
Route::get('/cadastro', [AdminController::class, 'clientesCreate'])->name('cadastro');
Route::post('/cadastro', [AdminController::class, 'clientesStore'])->name('clientes.store');
Route::get('/cadastro/sucesso', function () {
    return view('pages.cadastro-sucesso');
})->name('cadastro.sucesso');

Route::get('/consultar-cep/{cep}', [AdminController::class, 'consultarCEP'])->name('consultar.cep');

// adm
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthenticationController::class, 'adminLogin'])->name('admin.login');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Clientes 
    Route::get('/clientes', [AdminController::class, 'clientesIndex'])->name('admin.clientes.index');
    Route::get('/clientes/{id}', [AdminController::class, 'clientesShow'])->name('admin.clientes.show');
    Route::post('/clientes', [AdminController::class, 'clientesStore'])->name('admin.clientes.store');
    Route::put('/clientes/{id}', [AdminController::class, 'clientesUpdate'])->name('admin.clientes.update');
    Route::delete('/clientes/{id}', [AdminController::class, 'clientesDestroy'])->name('admin.clientes.destroy');
    
    // Produtos 
    Route::get('/produtos', [AdminController::class, 'produtosIndex'])->name('admin.produtos.index');
    Route::get('/produtos/create', [AdminController::class, 'produtosCreate'])->name('admin.produtos.create');
    Route::post('/produtos', [AdminController::class, 'produtosStore'])->name('admin.produtos.store');
    Route::get('/produtos/{id}/edit', [AdminController::class, 'produtosEdit'])->name('admin.produtos.edit');
    Route::put('/produtos/{id}', [AdminController::class, 'produtosUpdate'])->name('admin.produtos.update');
    Route::delete('/produtos/{id}', [AdminController::class, 'produtosDestroy'])->name('admin.produtos.destroy');
});

route::fallback(function(){
    echo  'A rota acessada não existe. <a href=" '.route('home'). ' "> clique aqui<a/> para ir para página inicial'; 
});