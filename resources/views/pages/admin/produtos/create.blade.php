@extends('layouts.app')

@section('title', 'Cadastrar Produto')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Cadastro de Produto</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.produtos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome do Produto</label>
                            <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>

                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="4" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="preco" class="form-label">Preço</label>
                            <input type="number" class="form-control" id="preco" name="preco" step="0.01" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label for="imagem" class="form-label">Imagem do Produto</label>
                            <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*" required>
                            <div class="form-text">Formatos permitidos: JPEG, PNG, JPG, GIF. Tamanho máximo: 2MB.</div>
                        </div>

                        <button type="submit" class="btn btn-primary">Cadastrar Produto</button>
                        <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary">Ver Clientes</a>
                        <a href="{{ route('produtos.index') }}" class="btn btn-info">Ver Produtos</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection