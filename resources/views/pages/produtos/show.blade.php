@extends('layouts.app')

@section('title', 'Detalhes do Produto')

@section('content')
<div class="row">
    <div class="col-md-6">
        <img src="https://via.placeholder.com/500x400?text=Produto+{{ $id }}" class="img-fluid rounded" alt="Produto {{ $id }}">
    </div>
    <div class="col-md-6">
        <h1>Produto {{ $id }}</h1>
        <p class="text-muted">Código: PROD{{ str_pad($id, 3, '0', STR_PAD_LEFT) }}</p>
        <p class="lead">Descrição detalhada do produto {{ $id }}. Este produto possui características exclusivas e é fabricado com os melhores materiais do mercado.</p>
        
        <div class="d-flex justify-content-between align-items-center mt-4">
            <h3 class="text-primary">R$ {{ number_format(rand(100, 1000), 2, ',', '.') }}</h3>
            <x-botao cor="success">Adicionar ao Carrinho</x-botao>
        </div>
        
        <div class="mt-4">
            <h4>Especificações</h4>
            <ul>
                <li>Material: Premium</li>
                <li>Dimensões: 10x15x20 cm</li>
                <li>Peso: 500g</li>
                <li>Garantia: 12 meses</li>
            </ul>
        </div>
    </div>
</div>
@endsection