@extends('layouts.app')

@section('title', 'Dashboard Administrativo')

@section('content')
<h1 class="mb-4">Dashboard Administrativo</h1>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white text-center p-3">
            <h5>Total de Produtos</h5>
            <h2>42</h2>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white text-center p-3">
            <h5>Total de Clientes</h5>
            <h2>128</h2>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white text-center p-3">
            <h5>Pedidos do Mês</h5>
            <h2>56</h2>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-dark text-center p-3">
            <h5>Faturamento</h5>
            <h2>R$ 12.540,00</h2>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Últimos Pedidos</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @for($i = 1; $i <= 5; $i++)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Pedido #00{{ $i }}
                        <span class="badge bg-primary rounded-pill">R$ {{ number_format(rand(100, 500), 2, ',', '.') }}</span>
                    </li>
                    @endfor
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Produtos Mais Vendidos</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @for($i = 1; $i <= 5; $i++)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Produto {{ $i }}
                        <span class="badge bg-success rounded-pill">{{ rand(10, 50) }} vendas</span>
                    </li>
                    @endfor
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection