@extends('layouts.app')

@section('title', 'Nossos Produtos')

@section('content')
<h1 class="mb-4">Nossos Produtos</h1>

@if($produtos->count() > 0)
<div class="row">
    @foreach($produtos as $produto)
    <div class="col-md-4 mb-4">
        <x-card-produto 
            id="{{ $produto->id }}"
            nome="{{ $produto->nome }}"
            descricao="{{ $produto->descricao }}"
            preco="{{ $produto->preco }}"
            imagem="{{ $produto->imagem ? asset('storage/' . $produto->imagem) : 'https://via.placeholder.com/300x200?text=Sem+Imagem' }}"
        />
    </div>
    @endforeach
</div>
@else
<div class="alert alert-info text-center">
    <h4>Nenhum produto cadastrado ainda</h4>
    <p>Seja o primeiro a cadastrar um produto!</p>
    @if(Route::has('admin.produtos.create'))
        <a href="{{ route('admin.produtos.create') }}" class="btn btn-primary">Cadastrar Primeiro Produto</a>
    @endif
</div>
@endIf

@endsection