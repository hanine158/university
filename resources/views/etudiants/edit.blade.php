@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Modifier étudiant</h2>

    <form action="{{ route('etudiants.update', $etudiant->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nom :</label>
            <input type="text" name="nom" value="{{ $etudiant->nom }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Prénom :</label>
            <input type="text" name="prenom" value="{{ $etudiant->prenom }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email :</label>
            <input type="email" name="email" value="{{ $etudiant->email }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Téléphone :</label>
            <input type="text" name="telephone" value="{{ $etudiant->telephone }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Filière :</label>
            <input type="text" name="filiere" value="{{ $etudiant->filiere }}" class="form-control">
        </div>

        <button class="btn btn-primary">Modifier</button>
    </form>
</div>
@endsection
