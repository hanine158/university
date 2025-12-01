@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des salles</h2>
    <a href="{{ route('salles.create') }}" class="btn btn-primary mb-3">Ajouter une salle</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Num Salle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salles as $salle)
                <tr>
                    <td>{{ $salle->id }}</td>
                    <td>{{ $salle->nom }}</td>
                    <td>{{ $salle->num_salle }}</td>
                    <td>
                        <a href="{{ route('salles.edit', $salle->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('salles.destroy', $salle->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous supprimer cette salle ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
