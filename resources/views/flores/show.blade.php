@extends('flores.layout')

@section('content')
<a href="{{ route('flores.index') }}" class="btn btn-secondary mb-3">Voltar</a>

<h2>{{ $flor->nome }}</h2>
<ul class="list-group">
    <li class="list-group-item"><strong>Família:</strong> {{ $flor->familia }}</li>
    <li class="list-group-item"><strong>Clima:</strong> {{ $flor->clima }}</li>
    <li class="list-group-item"><strong>Solo:</strong> {{ $flor->solo }}</li>
    <li class="list-group-item"><strong>Ciclo:</strong> {{ $flor->ciclo }}</li>
    <li class="list-group-item"><strong>Valor de Compra:</strong> R$ {{ number_format($flor->valor_de_compra, 2, ',', '.') }}</li>
    <li class="list-group-item"><strong>Disponível:</strong> {{ $flor->disponivel ? 'Sim' : 'Não' }}</li>
</ul>
@endsection
