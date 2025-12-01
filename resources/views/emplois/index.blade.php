@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Emplois du temps</h2>

    <!-- Formulaire de recherche -->
    <form action="{{ route('emplois.index') }}" method="GET" class="mb-3">
        <div class="row g-2">
            <div class="col">
                <input type="text" name="matiere" class="form-control" placeholder="Chercher par matière" value="{{ request('matiere') }}">
            </div>
            <div class="col">
                <select name="salle_id" class="form-control">
                    <option value="">-- Salle --</option>
                    @foreach($salles as $salle)
                        <option value="{{ $salle->id }}" {{ request('salle_id') == $salle->id ? 'selected' : '' }}>
                            {{ $salle->nom }} ({{ $salle->num_salle }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col">
                <input type="time" name="heure" class="form-control" value="{{ request('heure') }}">
            </div>
            <div class="col">
                <button type="submit" class="btn btn-primary">Chercher</button>
                <a href="{{ route('emplois.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <a href="{{ route('emplois.create') }}" class="btn btn-success mb-3">Ajouter un emploi</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Salle</th>
                <th>Matière</th>
                <th>Heure début</th>
                <th>Heure fin</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($emplois as $emploi)
                <tr>
                    <td>{{ $emploi->id }}</td>
                    <td>{{ $emploi->salle->nom ?? 'Non défini' }} ({{ $emploi->salle->num_salle ?? '-' }})</td>
                    <td>{{ $emploi->matiere }}</td>
                    <td>{{ $emploi->heure_debut }}</td>
                    <td>{{ $emploi->heure_fin }}</td>
                    <td>
                        <a href="{{ route('emplois.edit', $emploi->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('emplois.destroy', $emploi->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous supprimer cet emploi ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Aucun emploi trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination avec les filtres conservés -->
    {{ $emplois->withQueryString()->links() }}
</div>
@endsection
