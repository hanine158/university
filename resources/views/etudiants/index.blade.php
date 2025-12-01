@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2>Liste des étudiants</h2>
        <a href="{{ route('etudiants.create') }}" class="btn btn-primary">+ Ajouter</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped shadow">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Filière</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($etudiants as $e)
            <tr>
                <td>{{ $e->id }}</td>
                <td>{{ $e->nom }}</td>
                <td>{{ $e->prenom }}</td>
                <td>{{ $e->email }}</td>
                <td>{{ $e->telephone }}</td>
                <td>{{ $e->filiere }}</td>

                <td class="d-flex gap-2">
                    <a href="{{ route('etudiants.edit', $e->id) }}" class="btn btn-warning btn-sm">Modifier</a>

                    <form action="{{ route('etudiants.destroy', $e->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">
                            Supprimer
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
