@extends('layouts.app')

@section('title', 'Detalhes do Cliente')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Detalhes do Cliente</h1>
    <div>
        <x-botao cor="outline-secondary" href="{{ route('admin.clientes.index') }}">Voltar</x-botao>
        <x-botao cor="warning">Editar</x-botao>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Informações do Cliente</h5>
            </div>
            <div class="card-body text-center">
                <img src="https://mystickermania.com/cdn/stickers/disney-cartoons/phineas-ferb-doofenshmirtz-platypus-512x512.png" 
                     class="rounded-circle mb-3" 
                     alt="Foto do cliente">
                <h4>Bona {{ $id }}</h4>
                <p class="text-muted">ID: CLI{{ str_pad($id, 3, '0', STR_PAD_LEFT) }}</p>
                
                <div class="d-grid gap-2">
                    <x-botao cor="outline-primary">Enviar Mensagem</x-botao>
                    <x-botao cor="outline-success">Registrar Atendimento</x-botao>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Estatísticas</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Total de Pedidos:</span>
                    <strong>24</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Valor Gasto:</span>
                    <strong>R$ 5.847,90</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Última Compra:</span>
                    <strong>15/08/2023</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Status:</span>
                    <span class="badge bg-success">Cliente Ativo</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Dados Pessoais</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nome Completo:</strong> Você é o Bona? </p>
                        <p><strong>E-mail:</strong> bona{{ $id }}@exemplo.com</p>
                        <p><strong>Telefone:</strong> (47) 9{{ rand(1000, 9999) }}-{{ rand(1000, 9999) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>CPF/CNPJ:</strong> 123.456.789-0{{ $id }}</p>
                        <p><strong>Data de Cadastro:</strong> {{ now()->subDays(rand(10, 200))->format('d/m/Y') }}</p>
                        <p><strong>Tipo:</strong> Pessoa Física</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Endereço</h5>
            </div>
            <div class="card-body">
                <p>
                    Rua Dubirubidubadubirubiduba, 69 <br>
                    Complemento: A empresa do malvado Doofenshmirtz <br>
                    Bairro: Agente P<br>
                    Cidade: Três Estados - PF<br>
                    CEP: 175145205-16
                </p> 
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Últimos Pedidos</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Pedido</th>
                                <th>Data</th>
                                <th>Valor</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($i = 1; $i <= 5; $i++)
                            <tr>
                                <td>#00{{ $i }}</td>
                                <td>{{ now()->subDays($i*5)->format('d/m/Y') }}</td>
                                <td>R$ {{ number_format(rand(100, 500), 2, ',', '.') }}</td>
                                <td>
                                    @if($i % 3 == 0)
                                        <span class="badge bg-success">Entregue</span>
                                    @elseif($i % 3 == 1)
                                        <span class="badge bg-warning">Processando</span>
                                    @else
                                        <span class="badge bg-info">Enviado</span>
                                    @endif
                                </td>
                                <td>
                                    <x-botao cor="outline-info" size="sm">Detalhes</x-botao>
                                </td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection