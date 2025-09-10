@extends('layouts.app')

@section('title', 'Página Inicial')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="jumbotron bg-light p-5 rounded">
            <h1 class="display-4">Bem-vindo ao Sistema de Gestão Empresarial</h1>
            <p class="lead">Sistema completo para gerenciar sua empresa de forma eficiente.</p>
            <hr class="my-4">
            <p>Gerencie produtos, clientes e muito mais em um único lugar.</p>
            <x-botao cor="primary" size="lg" href="{{ route('produtos.index') }}">Ver Produtos</x-botao>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Produtos</h5>
                <p class="card-text">Gerencie seu catálogo de produtos</p>
                <x-botao cor="outline-primary" href="{{ route('produtos.index') }}">Acessar</x-botao>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Clientes</h5>
                <p class="card-text">Controle seus clientes</p>
                <x-botao cor="outline-primary" href="{{ route('admin.clientes.index') }}">Acessar</x-botao>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Relatórios</h5>
                <p class="card-text">Acompanhe o desempenho</p>
                <x-botao cor="outline-primary" href="{{ route('admin.dashboard') }}">Acessar</x-botao>
            </div>
        </div>
    </div>
</div>
@endsection