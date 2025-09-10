@extends('layouts.app')

@section('title', 'Criar Conta')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Criar Nova Conta</h4>
            </div>
            <div class="card-body">
                <form>
                    <div class="row">
                        <div class="col-md-6">
                            <x-input type="text" name="nome" label="Nome Completo" placeholder="Nome completo" />
                        </div>
                        <div class="col-md-6">
                            <x-input type="text" name="empresa" label="Nome da Empresa" placeholder="Nome da sua empresa" />
                        </div>
                    </div>

                    <x-input type="email" name="email" label="E-mail" placeholder="Seu e-mail" />
                    
                    <div class="row">
                        <div class="col-md-6">
                            <x-input type="password" name="password" label="Senha" placeholder="Crie uma senha segura" />
                        </div>
                        <div class="col-md-6">
                            <x-input type="password" name="password_confirmation" label="Confirmar Senha" placeholder="Repita a senha" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-input type="tel" name="telefone" label="Telefone" placeholder="(47) 99999-9999" />
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="plano" class="form-label">Plano Escolhido</label>
                                <select class="form-select" id="plano" name="plano">
                                    <option selected>Selecione um plano</option>
                                    <option value="basico">Básico - R$ 19,99/mês</option>
                                    <option value="profissional">Profissional - R$ 59,99/mês</option>
                                    <option value="empresarial">Empresarial - R$ 151,99/mês</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="termos">
                        <label class="form-check-label" for="termos">
                            Aceito os <a href="#">termos de uso</a> e <a href="#">política de privacidade</a>
                        </label>
                    </div>
                    
                    <div class="d-grid">
                        <x-botao type="submit" cor="primary">Criar Conta</x-botao>
                    </div>
                    
                    <div class="text-center mt-3">
                        <p>Já tem uma conta? <a href="{{ route('login') }}">Faça login aqui</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection