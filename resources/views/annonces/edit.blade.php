@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier l'annonce</h2>

    <form action="{{ route('annonces.update', $annonce->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="titre" class="form-control" value="{{ old('titre', $annonce->titre) }}" required>
        </div>

        <div class="mb-3">
            <label>Salle</label>
            <select name="salle_id" class="form-control" required>
                <option value="">-- Sélectionner une salle --</option>
                @foreach($salles as $salle)
                    <option value="{{ $salle->id }}" {{ $annonce->salle_id == $salle->id ? 'selected' : '' }}>
                        {{ $salle->nom }} ({{ $salle->num_salle }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Heure</label>
            <input type="time" name="heure" class="form-control" value="{{ old('heure', $annonce->heure) }}" required>
        </div>

        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
</div>
@endsection
