<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Produto;

class ProdutoController extends Controller
{
    public function index()
    {
        $produtos = Produto::all(); // Busca todos os produtos do banco
        return view('pages.produtos.index', compact('produtos'));
    }
    
    public function show($id)
    {
        $produto = Produto::findOrFail($id); // Busca produto específico
        return view('pages.produtos.show', compact('produto'));
    }

    public function create()
    {
        return view('pages.admin.produtos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'preco' => 'required|numeric|min:0',
            'imagem' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Upload da imagem
        if ($request->hasFile('imagem')) {
            $caminhoImagem = $request->file('imagem')->store('produtos', 'public');
            $validated['imagem'] = $caminhoImagem;
        }

        Produto::create($validated);

        return redirect()->route('admin.produtos.create')->with('success', 'Produto cadastrado com sucesso!');
    }
}