@extends('layouts.app')

@section('title', 'Sobre Nós')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1 class="mb-4">Sobre a Gestão Empresarial - Desenvolvimento Web II</h1>
        
        <div class="card mb-4">
            <div class="card-body">
                <h3 class="card-title">Nossa História</h3>
                <p class="card-text">
                    Fundada em 2025, a Gestão Empresarial é um trabalho feito sobre supervisão do Bona tendo em vista
                    um site de gestão de pequenas e médias empresas com praticidade, lembramos que este site é meramente
                    educativo e para fins didáticos S2. 
                </p>
                <p class="card-text">
                    Por favor não me reprova :)
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h4 class="card-title">Missão</h4>
                        <p class="card-text">
                            Nossa missão é tirar um 10 por quê este trabalho ta valendo 40% da minha nota ,_, 
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h4 class="card-title">Visão</h4>
                        <p class="card-text">
                            Ser referência em sistemas de gestão nos trabalhos de desenvolvimento Web II
                            na UNC até 2025.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h3 class="card-title">Nossos Valores</h3>
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        <div class="bg-light p-3 rounded">
                            <h5>Me da nota Bona PF</h5>
                            <p>Buscamos sempre não reprovar nas disciplinas</p>
                        </div>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="bg-light p-3 rounded">
                            <h5>Simplicidade</h5>
                            <p>Sistemas intuitivos que qualquer pessoa pode usar até mesmo umais tais lendas da turma ai</p>
                        </div>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="bg-light p-3 rounded">
                            <h5>Compromisso</h5>
                            <p>Mesmo estando fora da bolsa comprometo-me a manter minhas faltas abaixo de 25%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Nossa Equipe</h3>
                <p class="card-text">
                    Contamos com uma equipe de uma única pessoa (eu mesma ) a qual não sou especialista em 
                    gestão, tecnologia e experiência do usuário, mas to comprometida em entregar o melhor produto possível.
                </p>
                
                  <div class="row mt-4 align-items-center">

    <div class="col-md-4 text-center mb-3 mb-md-2">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTpOVPV1qMm6NGt4cuDtdz-RW7sjvTYYs_dNQ&s" 
             class="rounded-circle img-fluid" 
             alt="Euzinha" 
             width="200" 
             height="200">
    </div>
    
    <div class="col-md-8">
        <h5>Nathália Paluch Sampaio</h5>
        <p class="text-muted">Desenvolvedora Full Stack & CEO de Tudo</p>
    
        <div class="mt-3">
            <span class="badge bg-primary me-2 mb-2">Laravel</span>
            <span class="badge bg-success me-2 mb-2">Bootstrap</span>
            <span class="badge bg-info me-2 mb-2">PHP</span>
            <span class="badge bg-warning me-2 mb-2">JavaScript</span>
            <span class="badge bg-danger mb-2">MySQL</span>
        </div>
    </div>
</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection