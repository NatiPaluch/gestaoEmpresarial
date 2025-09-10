@extends('layouts.app')

@section('title', 'Nossos Produtos')

@section('content')
<h1 class="mb-4">Nossos Produtos</h1>

<div class="row">
    @for($i = 1; $i <= 6; $i++)
    <div class="col-md-4 mb-4">
        <x-card-produto 
            id="{{ $i }}"
            nome="Produto {{ $i }}"
            descricao="Descrição do produto {{ $i }}. Excelente qualidade e durabilidade."
            preco="{{ rand(10, 100) * 10 }}"
            imagem="https://via.placeholder.com/300x200?text=Produto+{{ $i }}"
        />
    </div>
    @endfor
</div>
@endsection