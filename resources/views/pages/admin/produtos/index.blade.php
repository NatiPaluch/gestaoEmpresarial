@extends('layouts.app')

@section('title', 'Gerenciar Produtos')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gerenciar Produtos</h1>
        <a href="{{ route('admin.produtos.create') }}" class="btn btn-success">Novo Produto</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($produtos->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Imagem</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Preço</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produtos as $produto)
                    <tr>
                        <td>{{ $produto->id }}</td>
                        <td>
                            @if($produto->imagem)
                                <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/50x50?text=Sem+Imagem" alt="Sem imagem" style="width: 50px; height: 50px;">
                            @endif
                        </td>
                        <td>{{ $produto->nome }}</td>
                        <td>{{ Str::limit($produto->descricao, 50) }}</td>
                        <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('produtos.show', $produto->id) }}" class="btn btn-outline-primary btn-sm">Ver</a>
                            <a href="{{ route('admin.produtos.edit', $produto->id) }}" class="btn btn-outline-warning btn-sm">Editar</a>
                            <form action="{{ route('admin.produtos.destroy', $produto->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este produto?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center">
            <h5>Nenhum produto cadastrado</h5>
            <p>Comece cadastrando seu primeiro produto!</p>
            <a href="{{ route('admin.produtos.create') }}" class="btn btn-primary">Cadastrar Primeiro Produto</a>
        </div>
    @endif

    <div class="mt-3">
        <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary">Ver Clientes</a>
        <a href="{{ route('produtos.index') }}" class="btn btn-info">Ver Produtos Públicos</a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark">Dashboard</a>
    </div>
</div>
@endsection