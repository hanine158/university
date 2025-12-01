@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier le cours</h2>

    <form action="{{ route('cours.update', $cours->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nom du cours</label>
            <input type="text" name="nom" class="form-control" value="{{ $cours->nom }}" required>
        </div>

        <div class="mb-3">
            <label>Professeur</label>
            <select name="prof_id" class="form-control" required>
                <option value="">Sélectionner un professeur</option>
                @foreach($profs as $p)
                    <option value="{{ $p->id }}" {{ $cours->prof_id == $p->id ? 'selected' : '' }}>{{ $p->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Salle</label>
            <select name="salle_id" class="form-control" required>
                <option value="">Sélectionner une salle</option>
                @foreach($salles as $s)
                    <option value="{{ $s->id }}" {{ $cours->salle_id == $s->id ? 'selected' : '' }}>{{ $s->num_salle }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Modifier</button>
    </form>
</div>
@endsection
