<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function create()
    {
        return view('pages.cadastro');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'sobrenome' => 'required|string|max:255',
            'cpf' => 'required|string|size:11|unique:clientes,cpf',
            'email' => 'required|email|unique:clientes,email',
            'cep' => 'required|string|size:8',
            'logradouro' => 'required|string|max:255',
            'bairro' => 'required|string|max:255',
            'cidade' => 'required|string|max:255',
            'uf' => 'required|string|size:2',
        ]);

        Cliente::create($validated);

        return redirect()->route('cadastro.sucesso');
    }
}