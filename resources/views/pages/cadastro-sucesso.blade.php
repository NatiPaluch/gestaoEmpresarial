@extends('layouts.app')

@section('title', 'Cadastro Realizado')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h4 class="card-title text-success">Cadastro Realizado com Sucesso!</h4>
                    <p class="card-text">O cliente foi cadastrado com sucesso no sistema.</p>
                    <a href="{{ route('cadastro') }}" class="btn btn-primary">Cadastrar Novo Cliente</a>
                    <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary">Ver Todos os Clientes</a>
                    <a href="{{ route('home') }}" class="btn btn-info">Voltar para Home</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection