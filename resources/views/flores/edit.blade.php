@extends('flores.layout')

@section('content')
<a href="{{ route('flores.index') }}" class="btn btn-secondary mb-3">Voltar</a>

<h2>Editar Flor</h2>

<form action="{{ route('flores.update', $flor->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" value="{{ $flor->nome }}" required>
    </div>
    <div class="mb-3">
        <label>Família</label>
        <input type="text" name="familia" class="form-control" value="{{ $flor->familia }}">
    </div>
    <div class="mb-3">
        <label>Clima</label>
        <input type="text" name="clima" class="form-control" value="{{ $flor->clima }}">
    </div>
    <div class="mb-3">
        <label>Solo</label>
        <input type="text" name="solo" class="form-control" value="{{ $flor->solo }}">
    </div>
    <div class="mb-3">
        <label>Ciclo</label>
        <input type="text" name="ciclo" class="form-control" value="{{ $flor->ciclo }}">
    </div>
    <div class="mb-3">
        <label>Valor de Compra</label>
        <input type="number" step="0.01" name="valor_de_compra" class="form-control" value="{{ $flor->valor_de_compra }}" required>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="disponivel" class="form-check-input" {{ $flor->disponivel ? 'checked' : '' }}>
        <label class="form-check-label">Disponível</label>
    </div>
    <button type="submit" class="btn btn-success">Atualizar</button>
</form>
@endsection
