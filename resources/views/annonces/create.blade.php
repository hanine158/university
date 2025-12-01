@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Ajouter une annonce</h2>

    <form action="{{ route('annonces.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="titre" class="form-control" value="{{ old('titre') }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Salle</label>
            <select name="salle_id" class="form-control">
                <option value="">-- Sélectionner une salle --</option>
                @foreach($salles as $salle)
                    <option value="{{ $salle->id }}" {{ old('salle_id') == $salle->id ? 'selected' : '' }}>
                        {{ $salle->nom }} ({{ $salle->num_salle }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Heure</label>
            <input type="time" name="heure" class="form-control" value="{{ old('heure') }}">
        </div>

        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
</div>
@endsection
