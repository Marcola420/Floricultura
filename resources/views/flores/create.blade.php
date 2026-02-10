@extends('flores.layout')

@section('content')
<a href="{{ route('flores.index') }}" class="btn btn-secondary mb-3">Voltar</a>

<h2>Adicionar Flor</h2>

<form action="{{ route('flores.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Família</label>
        <input type="text" name="familia" class="form-control">
    </div>
    <div class="mb-3">
        <label>Clima</label>
        <input type="text" name="clima" class="form-control">
    </div>
    <div class="mb-3">
        <label>Solo</label>
        <input type="text" name="solo" class="form-control">
    </div>
    <div class="mb-3">
        <label>Ciclo</label>
        <input type="text" name="ciclo" class="form-control">
    </div>
    <div class="mb-3">
        <label>Valor de Compra</label>
        <input type="number" step="0.01" name="valor_de_compra" class="form-control" required>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="disponivel" class="form-check-input" checked>
        <label class="form-check-label">Disponível</label>
    </div>
    <button type="submit" class="btn btn-success">Salvar</button>
</form>
@endsection
