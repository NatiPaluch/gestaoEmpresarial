@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Login</h4>
            </div>
            <div class="card-body">
                <form>
                    <x-input type="email" name="email" label="E-mail" placeholder="Seu e-mail" />
                    <x-input type="password" name="password" label="Senha" placeholder="Sua senha" />
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label" for="remember">
                            Lembrar-me
                        </label>
                    </div>
                    
                    <div class="d-grid">
                        <x-botao type="submit" cor="primary">Entrar</x-botao>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="#">Esqueci minha senha</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection