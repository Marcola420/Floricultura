@extends('flores.layout')

@section('content')
<a href="{{ route('flores.create') }}" class="btn btn-success mb-3">Adicionar Flor</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nome</th>
            <th>Família</th>
            <th>Clima</th>
            <th>Solo</th>
            <th>Ciclo</th>
            <th>Valor</th>
            <th>Disponível</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($flores as $flor)
        <tr>
            <td>{{ $flor->nome }}</td>
            <td>{{ $flor->familia }}</td>
            <td>{{ $flor->clima }}</td>
            <td>{{ $flor->solo }}</td>
            <td>{{ $flor->ciclo }}</td>
            <td>R$ {{ number_format($flor->valor_de_compra, 2, ',', '.') }}</td>
            <td>{{ $flor->disponivel ? 'Sim' : 'Não' }}</td>
            <td>
                <a href="{{ route('flores.show', $flor->id) }}" class="btn btn-primary btn-sm">Ver</a>
                <a href="{{ route('flores.edit', $flor->id) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('flores.destroy', $flor->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Deseja realmente deletar?')">Deletar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
