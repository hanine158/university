@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Ajouter un emploi</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('emplois.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Salle</label>
            <select name="salle_id" class="form-control" required>
                <option value="">-- Choisir une salle --</option>
                @foreach($salles as $salle)
                    <option value="{{ $salle->id }}">{{ $salle->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Matière</label>
            <input type="text" name="matiere" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Heure début</label>
            <input type="time" name="heure_debut" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Heure fin</label>
            <input type="time" name="heure_fin" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
</div>
@endsection
