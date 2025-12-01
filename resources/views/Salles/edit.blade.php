@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier la salle</h2>

    <form action="{{ route('salles.update', $salle->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $salle->nom) }}" required>
        </div>
        <div class="mb-3">
            <label>Num Salle</label>
            <input type="text" name="num_salle" class="form-control" value="{{ old('num_salle', $salle->num_salle) }}">
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
</div>
@endsection
