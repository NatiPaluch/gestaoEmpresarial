@extends('layouts.app')

@section('title', 'Editar Produto')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Editar Produto</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.produtos.update', $produto->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome do Produto</label>
                            <input type="text" class="form-control" id="nome" name="nome" value="{{ old('nome', $produto->nome) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="4" required>{{ old('descricao', $produto->descricao) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="preco" class="form-label">Preço</label>
                            <input type="number" class="form-control" id="preco" name="preco" step="0.01" min="0" value="{{ old('preco', $produto->preco) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="imagem" class="form-label">Imagem do Produto</label>
                            
                            @if($produto->imagem)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" class="img-thumbnail" style="max-width: 200px;">
                                    <p class="text-muted small">Imagem atual</p>
                                </div>
                            @endif
                            
                            <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*">
                            <div class="form-text">Deixe em branco para manter a imagem atual. Formatos permitidos: JPEG, PNG, JPG, GIF. Tamanho máximo: 2MB.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Atualizar Produto</button>
                            <a href="{{ route('admin.produtos.index') }}" class="btn btn-secondary">Cancelar</a>
                            <a href="{{ route('admin.produtos.create') }}" class="btn btn-success">Novo Produto</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection