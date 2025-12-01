@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des cours</h2>
    <a href="{{ route('cours.create') }}" class="btn btn-primary mb-3">Ajouter un cours</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Professeur</th>
                <th>Salle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cours as $c)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $c->nom }}</td>
                <td>{{ $c->prof->nom }}</td>
                <td>{{ $c->salle->num_salle }}</td>
                <td>
                    <a href="{{ route('cours.edit', $c->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('cours.destroy', $c->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous supprimer ce cours ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
