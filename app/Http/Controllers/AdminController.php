<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalClientes = Cliente::count();
        $totalProdutos = Produto::count();
        
        return view('pages.admin.dashboard', compact('totalClientes', 'totalProdutos'));
    }
    
    public function clientesIndex()
    {
        $clientes = Cliente::all();
        return view('pages.admin.clientes.index', compact('clientes'));
    }
    
    public function clientesShow($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('pages.admin.clientes.show', compact('cliente'));
    }

    public function clientesCreate()
    {
        return view('pages.cadastro');
    }

    public function clientesStore(Request $request)
    {
        try {
            // Pré-processamento: remove máscaras do CPF e CEP
            $dados = $request->all();
            $dados['cpf'] = preg_replace('/[^0-9]/', '', $request->cpf);
            $dados['cep'] = preg_replace('/[^0-9]/', '', $request->cep);
            
            $validated = validator($dados, [
                'nome' => 'required|string|max:255',
                'sobrenome' => 'required|string|max:255',
                'cpf' => 'required|string|size:11|unique:clientes,cpf',
                'email' => 'required|email|unique:clientes,email',
                'cep' => 'required|string|size:8',
                'logradouro' => 'required|string|max:255',
                'bairro' => 'required|string|max:255',
                'cidade' => 'required|string|max:255',
                'uf' => 'required|string|size:2',
            ])->validate();

            Cliente::create($validated);

            return redirect()->route('cadastro.sucesso');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao cadastrar cliente: ' . $e->getMessage())->withInput();
        }
    }

    // MÉTODO NOVO: Consulta ViaCEP via API
    public function consultarCEP($cep)
    {
        try {
            // Remove caracteres não numéricos
            $cep = preg_replace('/[^0-9]/', '', $cep);
            
            if (strlen($cep) !== 8) {
                return response()->json([
                    'success' => false,
                    'message' => 'CEP deve ter 8 dígitos'
                ], 400);
            }

            // Consulta ViaCEP
            $response = Http::get("https://viacep.com.br/ws/{$cep}/json/");
            
            if ($response->failed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao consultar ViaCEP'
                ], 500);
            }

            $data = $response->json();

            if (isset($data['erro'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'CEP não encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'logradouro' => $data['logradouro'] ?? '',
                    'bairro' => $data['bairro'] ?? '',
                    'cidade' => $data['localidade'] ?? '',
                    'uf' => $data['uf'] ?? ''
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    public function clientesUpdate(Request $request, $id)
    {
        try {
            $cliente = Cliente::findOrFail($id);

            // Pré-processamento: remove máscaras do CPF e CEP
            $dados = $request->all();
            $dados['cpf'] = preg_replace('/[^0-9]/', '', $request->cpf);
            $dados['cep'] = preg_replace('/[^0-9]/', '', $request->cep);

            $validated = validator($dados, [
                'nome' => 'required|string|max:255',
                'sobrenome' => 'required|string|max:255',
                'cpf' => 'required|string|size:11|unique:clientes,cpf,' . $id,
                'email' => 'required|email|unique:clientes,email,' . $id,
                'cep' => 'required|string|size:8',
                'logradouro' => 'required|string|max:255',
                'bairro' => 'required|string|max:255',
                'cidade' => 'required|string|max:255',
                'uf' => 'required|string|size:2',
            ])->validate();

            $cliente->update($validated);

            return redirect()->route('admin.clientes.index')->with('success', 'Cliente atualizado com sucesso!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao atualizar cliente: ' . $e->getMessage())->withInput();
        }
    }

    public function clientesDestroy($id)
    {
        try {
            $cliente = Cliente::findOrFail($id);
            $cliente->delete();

            return redirect()->route('admin.clientes.index')->with('success', 'Cliente excluído com sucesso!');

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao excluir cliente: ' . $e->getMessage());
        }
    }

    // Métodos para Produtos
    public function produtosCreate()
    {
        return view('pages.admin.produtos.create');
    }

    public function produtosStore(Request $request)
    {
        try {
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

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao cadastrar produto: ' . $e->getMessage())->withInput();
        }
    }

    public function produtosIndex()
    {
        $produtos = Produto::all();
        return view('pages.admin.produtos.index', compact('produtos'));
    }

    public function produtosEdit($id)
    {
        $produto = Produto::findOrFail($id);
        return view('pages.admin.produtos.edit', compact('produto'));
    }

    public function produtosUpdate(Request $request, $id)
    {
        try {
            $produto = Produto::findOrFail($id);

            $validated = $request->validate([
                'nome' => 'required|string|max:255',
                'descricao' => 'required|string',
                'preco' => 'required|numeric|min:0',
                'imagem' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            // Upload da nova imagem (se fornecida)
            if ($request->hasFile('imagem')) {
                // Remove a imagem antiga
                if ($produto->imagem) {
                    Storage::disk('public')->delete($produto->imagem);
                }
                
                $caminhoImagem = $request->file('imagem')->store('produtos', 'public');
                $validated['imagem'] = $caminhoImagem;
            }

            $produto->update($validated);

            return redirect()->route('admin.produtos.index')->with('success', 'Produto atualizado com sucesso!');

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao atualizar produto: ' . $e->getMessage())->withInput();
        }
    }

    public function produtosDestroy($id)
    {
        try {
            $produto = Produto::findOrFail($id);
            
            // Remove a imagem
            if ($produto->imagem) {
                Storage::disk('public')->delete($produto->imagem);
            }
            
            $produto->delete();

            return redirect()->route('admin.produtos.index')->with('success', 'Produto excluído com sucesso!');

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao excluir produto: ' . $e->getMessage());
        }
    }
}