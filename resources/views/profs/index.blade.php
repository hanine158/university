@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des Professeurs</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('profs.create') }}" class="btn btn-primary mb-3">Ajouter un Prof</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($profs as $prof)
            <tr>
                <td>{{ $prof->id }}</td>
                <td>{{ $prof->nom }}</td>
                <td>{{ $prof->prenom }}</td>
                <td>{{ $prof->email }}</td>
                <td>{{ $prof->telephone }}</td>
                <td>
                    <a href="{{ route('profs.edit', $prof->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('profs.destroy', $prof->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer ce prof ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
