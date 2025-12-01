@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des annonces</h2>
    <a href="{{ route('annonces.create') }}" class="btn btn-primary mb-3">Ajouter une annonce</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Salle</th>
                <th>Heure</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($annonces as $annonce)
                <tr>
                    <td>{{ $annonce->id }}</td>
                    <td>{{ $annonce->titre }}</td>
                    <td>{{ $annonce->salle->nom }} ({{ $annonce->salle->num_salle }})</td>
                    <td>{{ $annonce->heure }}</td>
                    <td>
                        <a href="{{ route('annonces.edit', $annonce->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('annonces.destroy', $annonce->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous supprimer cette annonce ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
