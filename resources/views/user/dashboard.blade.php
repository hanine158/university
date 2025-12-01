@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 fw-bold text-dark mb-1">Dashboard Utilisateur</h1>
                    <p class="text-muted mb-0">Consultation des informations de l'université</p>
                </div>
                <div>
                    <span class="badge bg-info fs-6 px-3 py-2">
                        <i class="bi bi-eye me-2"></i>Mode Lecture
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white py-4">
                    <i class="bi bi-person-badge fs-2 mb-2"></i>
                    <h3 class="mb-0 fw-bold">{{ $profs->count() ?? 0 }}</h3>
                    <small class="text-white-50">Professeurs</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white py-4">
                    <i class="bi bi-people fs-2 mb-2"></i>
                    <h3 class="mb-0 fw-bold">{{ $etudiants->count() ?? 0 }}</h3>
                    <small class="text-white-50">Étudiants</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white py-4">
                    <i class="bi bi-book fs-2 mb-2"></i>
                    <h3 class="mb-0 fw-bold">{{ $cours->count() ?? 0 }}</h3>
                    <small class="text-white-50">Cours</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                <div class="card-body text-dark py-4">
                    <i class="bi bi-megaphone fs-2 mb-2 text-primary"></i>
                    <h3 class="mb-0 fw-bold text-dark">{{ $annonces->count() ?? 0 }}</h3>
                    <small class="text-muted">Annonces</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs mb-4" id="dashboardTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="profs-tab" data-bs-toggle="tab" data-bs-target="#profs" type="button" role="tab">
                <i class="bi bi-person-badge me-2"></i>Professeurs
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="etudiants-tab" data-bs-toggle="tab" data-bs-target="#etudiants" type="button" role="tab">
                <i class="bi bi-people me-2"></i>Étudiants
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="annonces-tab" data-bs-toggle="tab" data-bs-target="#annonces" type="button" role="tab">
                <i class="bi bi-megaphone me-2"></i>Annonces
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="salles-tab" data-bs-toggle="tab" data-bs-target="#salles" type="button" role="tab">
                <i class="bi bi-door-open me-2"></i>Salles
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="cours-tab" data-bs-toggle="tab" data-bs-target="#cours" type="button" role="tab">
                <i class="bi bi-book me-2"></i>Cours
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="emplois-tab" data-bs-toggle="tab" data-bs-target="#emplois" type="button" role="tab">
                <i class="bi bi-calendar-week me-2"></i>Emplois
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="dashboardTabsContent">
        <!-- Professeurs Tab -->
        <div class="tab-pane fade show active" id="profs" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Liste des Professeurs</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($profs as $prof)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $prof->id }}</span></td>
                                        <td><strong>{{ $prof->name }}</strong></td>
                                        <td>{{ $prof->email }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                            Aucun professeur enregistré
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Étudiants Tab -->
        <div class="tab-pane fade" id="etudiants" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Liste des Étudiants</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($etudiants as $etudiant)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $etudiant->id }}</span></td>
                                        <td><strong>{{ $etudiant->name }}</strong></td>
                                        <td>{{ $etudiant->email }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                            Aucun étudiant enregistré
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Annonces Tab -->
        <div class="tab-pane fade" id="annonces" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Liste des Annonces</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Titre</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($annonces as $annonce)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $annonce->id }}</span></td>
                                        <td><strong>{{ $annonce->titre }}</strong></td>
                                        <td>{{ Str::limit($annonce->description, 50) }}</td>
                                        <td><small class="text-muted">{{ $annonce->created_at->format('d/m/Y') }}</small></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                            Aucune annonce enregistrée
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Salles Tab -->
        <div class="tab-pane fade" id="salles" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Liste des Salles</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Numéro</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($salles as $salle)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $salle->id }}</span></td>
                                        <td><strong>{{ $salle->nom ?? 'N/A' }}</strong></td>
                                        <td>{{ $salle->num_salle ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                            Aucune salle enregistrée
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cours Tab -->
        <div class="tab-pane fade" id="cours" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Liste des Cours</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Titre</th>
                                    <th scope="col">Professeur</th>
                                    <th scope="col">Salle</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cours as $c)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $c->id }}</span></td>
                                        <td><strong>{{ $c->nom ?? 'N/A' }}</strong></td>
                                        <td>{{ $c->prof->name ?? 'N/A' }}</td>
                                        <td>{{ $c->salle->nom ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                            Aucun cours enregistré
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Emplois Tab -->
        <div class="tab-pane fade" id="emplois" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Emplois du Temps</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Matière</th>
                                    <th scope="col">Salle</th>
                                    <th scope="col">Heure Début</th>
                                    <th scope="col">Heure Fin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($emplois as $e)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $e->id }}</span></td>
                                        <td><strong>{{ $e->matiere }}</strong></td>
                                        <td>{{ $e->salle->nom ?? 'N/A' }}</td>
                                        <td><span class="badge bg-info">{{ $e->heure_debut }}</span></td>
                                        <td><span class="badge bg-warning text-dark">{{ $e->heure_fin }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                            Aucun emploi du temps enregistré
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-tabs .nav-link {
        color: #6c757d;
        border: none;
        border-bottom: 2px solid transparent;
    }
    .nav-tabs .nav-link:hover {
        border-color: transparent;
        border-bottom-color: #dee2e6;
    }
    .nav-tabs .nav-link.active {
        color: #0d6efd;
        background-color: transparent;
        border-color: transparent;
        border-bottom-color: #0d6efd;
        font-weight: 600;
    }
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection
