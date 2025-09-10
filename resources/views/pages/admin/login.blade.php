@extends('layouts.app')

@section('title', 'Login Administrativo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="text-center mb-4">
            <h2>Área Administrativa</h2>
            <p class="text-muted">Acesso restrito aos administradores do sistema</p>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Login Administrativo</h4>
            </div>
            <div class="card-body">
                <form>
                    <x-input type="email" name="email" label="E-mail Administrativo" placeholder="seu.email@empresa.com" />
                    <x-input type="password" name="password" label="Senha" placeholder="Sua senha administrativa" />
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label" for="remember">
                            Manter conectado
                        </label>
                    </div>
                    
                    <div class="d-grid">
                        <x-botao type="submit" cor="primary">Acessar Painel</x-botao>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="#">Esqueci minha senha administrativa</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="alert alert-warning mt-4" role="alert">
            <h5><i class="bi bi-exclamation-triangle"></i> Aviso de Segurança</h5>
            <p class="mb-0">
                Esta área é restrita apenas para funcionários autorizados. 
                Qualquer acesso não autorizado será registrado e poderá resultar em ações legais.
            </p>
        </div>
    </div>
</div>
@endsection