<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
</head>
<body>
    @extends('landing.layouts.landing')

@section('title', 'Notas')

@section('header')
    <h1>Notas</h1>
    <p><a href="{{ route('note.create') }}">Nueva nota</a></p>
@endsection

@section('content')
    @if ($notes->isEmpty())
        <p>No hay notas.</p>
    @else
        <table class="employees-table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($notes as $note)
                    <tr>
                        <td>{{ $note->title }}</td>
                        <td>{{ $note->date }}</td>
                        <td>{{ $note->done ? 'Completada' : 'Pendiente' }}</td>
                        <td>
                            <a href="{{ route('note.show', $note) }}">Ver</a> |
                            <a href="{{ route('note.edit', $note) }}">Editar</a> |
                            <form action="{{ route('note.destroy', $note) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Borrar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
</body>
</html>