@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Ajouter un étudiant</h2>

    <form action="{{ route('etudiants.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nom :</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Prénom :</label>
            <input type="text" name="prenom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email :</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Téléphone :</label>
            <input type="text" name="telephone" class="form-control">
        </div>

        <div class="mb-3">
            <label>Filière :</label>
            <input type="text" name="filiere" class="form-control">
        </div>

        <button class="btn btn-success">Enregistrer</button>
    </form>
</div>
@endsection
