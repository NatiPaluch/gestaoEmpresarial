<div class="card h-100">
    @if(isset($imagem))
    <img src="{{ $imagem }}" class="card-img-top" alt="{{ $nome }}">
    @endif
    <div class="card-body">
        <h5 class="card-title">{{ $nome }}</h5>
        <p class="card-text">{{ $descricao }}</p>
        <p class="card-text"><strong>R$ {{ number_format($preco, 2, ',', '.') }}</strong></p>
    </div>
    <div class="card-footer">
        <x-botao cor="primary" href="{{ route('produtos.show', $id) }}">Ver Detalhes</x-botao>
    </div>
</div>