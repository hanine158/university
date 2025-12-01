@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Ajouter une salle</h2>

    <form action="{{ route('salles.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
        </div>
        <div class="mb-3">
            <label>Num Salle</label>
            <input type="text" name="num_salle" class="form-control" value="{{ old('num_salle') }}">
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
</div>
@endsection
