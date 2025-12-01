@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier Professeur</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('profs.update', $prof->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ $prof->nom }}" required>
        </div>
        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ $prof->prenom }}" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $prof->email }}" required>
        </div>
        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control" value="{{ $prof->telephone }}">
        </div>
        <button type="submit" class="btn btn-primary">Modifier</button>
        <a href="{{ route('profs.index') }}" class="btn btn-secondary">Retour</a>
    </form>
</div>
@endsection
