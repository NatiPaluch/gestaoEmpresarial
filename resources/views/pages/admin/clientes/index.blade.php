@extends('layouts.app')

@section('title', 'Gerenciar Clientes')

@section('content')
<h1 class="mb-4">Gerenciar Clientes</h1>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Lista de Clientes</h5>
        <a href="{{ route('cadastro') }}" class="btn btn-success">Novo Cliente</a>
    </div>
    <div class="card-body">
        @if($clientes->count() > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>CPF</th>
                        <th>Cidade/UF</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->id }}</td>
                        <td>{{ $cliente->nome }} {{ $cliente->sobrenome }}</td>
                        <td>{{ $cliente->email }}</td>
                        <td>{{ $cliente->cpf }}</td>
                        <td>{{ $cliente->cidade }}/{{ $cliente->uf }}</td>
                        <td>
                            <x-botao cor="outline-primary" size="sm" href="{{ route('admin.clientes.show', $cliente->id) }}">Ver</x-botao>
                            <x-botao cor="outline-warning" size="sm" onclick="editarCliente({{ $cliente->id }})">Editar</x-botao>
                            <x-botao cor="outline-danger" size="sm" onclick="confirmarExclusao({{ $cliente->id }}, '{{ $cliente->nome }}')">Excluir</x-botao>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-info text-center">
                <h5>Nenhum cliente cadastrado</h5>
                <p>Comece cadastrando seu primeiro cliente!</p>
                <a href="{{ route('cadastro') }}" class="btn btn-primary">Cadastrar Primeiro Cliente</a>
            </div>
        @endif
    </div>
</div>

<!-- Modal para Novo Cliente (mantido para referência futura) -->
<div class="modal fade" id="modalNovoCliente" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Adicionar Novo Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-center">Use o formulário principal de cadastro para adicionar novos clientes.</p>
                <div class="text-center">
                    <a href="{{ route('cadastro') }}" class="btn btn-success">Ir para Cadastro</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
let clienteIdAtual = null;

function abrirModalNovoCliente() {
    const modal = new bootstrap.Modal(document.getElementById('modalNovoCliente'));
    modal.show();
}

function editarCliente(id) {
    clienteIdAtual = id;
    alert('Funcionalidade de edição será implementada em breve! Cliente ID: ' + id);
}

function confirmarExclusao(id, nome) {
    if (confirm(`Tem certeza que deseja excluir o cliente "${nome}"? Esta ação não pode ser desfeita.`)) {
        // Aqui você faria uma requisição AJAX para excluir
        console.log(`Excluindo cliente ID: ${id}`);
        
        // Simulação de exclusão
        setTimeout(() => {
            alert(`Cliente "${nome}" excluído com sucesso!`);
            window.location.reload();
        }, 500);
    }
}
</script>
@endsection