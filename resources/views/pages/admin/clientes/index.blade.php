@extends('layouts.app')

@section('title', 'Gerenciar Clientes')

@section('content')
<h1 class="mb-4">Gerenciar Clientes</h1>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Lista de Clientes</h5>
        <x-botao cor="success">Novo Cliente</x-botao>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @for($i = 1; $i <= 10; $i++)
                <tr>
                    <td>{{ $i }}</td>
                    <td>Bona {{ $i }}</td>
                    <td>Bona{{ $i }}@exemplo.com</td>
                    <td>(47) 9{{ rand(1000, 9999) }}-{{ rand(1000, 9999) }}</td>
                    <td>
                        <x-botao cor="outline-primary" size="sm" href="{{ route('admin.clientes.show', $i) }}">Ver</x-botao>
                        <x-botao cor="outline-warning" size="sm" onclick="editarCliente({{ $i }})">Editar</x-botao>
                        <x-botao cor="outline-danger" size="sm" onclick="confirmarExclusao({{ $i }}, 'Bona {{ $i }}')">Excluir</x-botao>
                    </td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalNovoCliente" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Adicionar Novo Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formNovoCliente">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <x-input type="text" name="nome" label="Nome Completo" placeholder="Nome do cliente" required />
                        </div>
                        <div class="col-md-6">
                            <x-input type="email" name="email" label="E-mail" placeholder="email@exemplo.com" required />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <x-input type="tel" name="telefone" label="Telefone" placeholder="(47) 99999-9999" />
                        </div>
                        <div class="col-md-6">
                            <x-input type="text" name="cpf" label="CPF" placeholder="000.000.000-00" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <x-input type="text" name="endereco" label="Endereço" placeholder="Rua, número, bairro, cidade" />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="" selected disabled>Selecione o status</option>
                            <option value="ativo">Ativo</option>
                            <option value="inativo">Inativo</option>
                            <option value="pendente">Pendente</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="salvarNovoCliente()">Salvar Cliente</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>

let clienteIdAtual = null;


function abrirModalNovoCliente() {

    document.getElementById('formNovoCliente').reset();
    
    const modal = new bootstrap.Modal(document.getElementById('modalNovoCliente'));
    modal.show();
}


function salvarNovoCliente() {

    const formData = {
        nome: document.querySelector('input[name="nome"]').value,
        email: document.querySelector('input[name="email"]').value,
        telefone: document.querySelector('input[name="telefone"]').value,
        cpf: document.querySelector('input[name="cpf"]').value,
        endereco: document.querySelector('input[name="endereco"]').value,
        status: document.querySelector('select[name="status"]').value,
        _token: document.querySelector('input[name="_token"]').value
    };
    

    if (!formData.nome || !formData.email || !formData.status) {
        alert('Por favor, preencha todos os campos obrigatórios!');
        return;
    }
    

    console.log('Dados do novo cliente:', formData);
    
   
      
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalNovoCliente'));
        modal.hide();
        
       
        alert('Cliente cadastrado com sucesso!');
        
        // Em uma aplicação real, aqui você recarregaria a tabela ou adicionaria a nova linha
        // Por enquanto, vamos recarregar a página para ver o efeito
        window.location.reload();
    }, 1000);
}


function editarCliente(id) {
    clienteIdAtual = id;
    
    
    const dadosCliente = {
        nome: `Bona ${id}`,
        email: `Bona${id}@exemplo.com`,
        telefone: `(47) 9${Math.floor(1000 + Math.random() * 9000)}-${Math.floor(1000 + Math.random() * 9000)}`,
        cpf: `${id}23.456.789-0${id}`,
        endereco: `Rua Exemplo, ${id}23, Centro, Cidade`,
        status: 'ativo'
    };
    
    
    console.log('Editando cliente:', dadosCliente);
    alert('Funcionalidade de edição será implementada em breve!');
}


function confirmarExclusao(id, nome) {
    if (confirm(`Tem certeza que deseja excluir o cliente "${nome}"? Esta ação não pode ser desfeita.`)) {
 
        console.log(`Excluindo cliente ID: ${id}`);
        
        setTimeout(() => {
            alert(`Cliente "${nome}" excluído com sucesso!`);
        }, 500);
    }
}
</script>
@endsection