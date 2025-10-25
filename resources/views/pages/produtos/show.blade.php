@extends('layouts.app')

@section('title', $produto->nome)

@section('content')
<div class="row">
    <div class="col-md-6">
        @if($produto->imagem)
            <img src="{{ asset('storage/' . $produto->imagem) }}" class="img-fluid rounded" alt="{{ $produto->nome }}">
        @else
            <img src="https://via.placeholder.com/500x400?text=Sem+Imagem" class="img-fluid rounded" alt="Sem imagem">
        @endif
    </div>
    <div class="col-md-6">
        <h1>{{ $produto->nome }}</h1>
        <p class="lead">{{ $produto->descricao }}</p>
        <h3 class="text-primary">R$ {{ number_format($produto->preco, 2, ',', '.') }}</h3>
        
        <div class="mt-4">
            <a href="{{ route('produtos.index') }}" class="btn btn-secondary">
                ← Voltar aos Produtos
            </a>
        </div>
    </div>
</div>
@endsection