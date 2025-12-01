@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 fw-bold text-dark mb-1">Dashboard Administrateur</h1>
                    <p class="text-muted mb-0">Vue d'ensemble de votre système universitaire</p>
                </div>
                <div>
                    <span class="badge bg-primary fs-6 px-3 py-2">
                        <i class="bi bi-calendar-check me-2"></i>{{ now()->format('d M Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">
        <!-- Professeurs Card -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100 hover-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="mb-3">
                        <i class="bi bi-person-badge fs-1"></i>
                    </div>
                    <h6 class="card-title mb-2 fw-semibold text-uppercase small">Professeurs</h6>
                    <h2 class="mb-0 fw-bold">{{ $profsCount ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Étudiants Card -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100 hover-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="mb-3">
                        <i class="bi bi-people fs-1"></i>
                    </div>
                    <h6 class="card-title mb-2 fw-semibold text-uppercase small">Étudiants</h6>
                    <h2 class="mb-0 fw-bold">{{ $etudiantsCount ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Salles Card -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100 hover-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="mb-3">
                        <i class="bi bi-door-open fs-1"></i>
                    </div>
                    <h6 class="card-title mb-2 fw-semibold text-uppercase small">Salles</h6>
                    <h2 class="mb-0 fw-bold">{{ $sallesCount ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Cours Card -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100 hover-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <div class="card-body text-white d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="mb-3">
                        <i class="bi bi-book fs-1"></i>
                    </div>
                    <h6 class="card-title mb-2 fw-semibold text-uppercase small">Cours</h6>
                    <h2 class="mb-0 fw-bold">{{ $coursCount ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Emplois Card -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100 hover-card" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);">
                <div class="card-body text-white d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="mb-3">
                        <i class="bi bi-calendar-week fs-1"></i>
                    </div>
                    <h6 class="card-title mb-2 fw-semibold text-uppercase small">Emplois</h6>
                    <h2 class="mb-0 fw-bold">{{ $emploisCount ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Annonces Card -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm h-100 hover-card" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                <div class="card-body text-dark d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="mb-3">
                        <i class="bi bi-megaphone fs-1 text-primary"></i>
                    </div>
                    <h6 class="card-title mb-2 fw-semibold text-uppercase small">Annonces</h6>
                    <h2 class="mb-0 fw-bold text-dark">{{ $annoncesCount ?? 0 }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-lightning-charge text-warning me-2"></i>Actions Rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <a href="{{ route('profs.index') }}" class="btn btn-outline-primary w-100 py-2">
                                <i class="bi bi-person-plus me-2"></i>Gérer Profs
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('etudiants.index') }}" class="btn btn-outline-danger w-100 py-2">
                                <i class="bi bi-people me-2"></i>Gérer Étudiants
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('cours.index') }}" class="btn btn-outline-success w-100 py-2">
                                <i class="bi bi-book me-2"></i>Gérer Cours
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('annonces.index') }}" class="btn btn-outline-info w-100 py-2">
                                <i class="bi bi-megaphone me-2"></i>Gérer Annonces
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Annonces Section -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-clock-history text-primary me-2"></i>Dernières Annonces
                    </h5>
                    <a href="{{ route('annonces.index') }}" class="btn btn-sm btn-outline-primary">
                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    @if($recentAnnonces && $recentAnnonces->count() > 0)
                        <div class="row g-4">
                            @foreach($recentAnnonces as $annonce)
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="card h-100 border shadow-sm hover-card">
                                        @if($annonce->image)
                                            <img src="{{ asset('storage/' . $annonce->image) }}" 
                                                 alt="{{ $annonce->titre }}" 
                                                 class="card-img-top" 
                                                 style="height: 200px; object-fit: cover;">
                                        @else
                                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                                <i class="bi bi-image text-muted fs-1"></i>
                                            </div>
                                        @endif
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold text-primary mb-2">{{ $annonce->titre }}</h6>
                                            <p class="card-text text-muted small mb-3">
                                                {{ Str::limit($annonce->description, 100) }}
                                            </p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ $annonce->created_at->format('d/m/Y') }}
                                                </small>
                                                <a href="{{ route('annonces.index') }}" class="btn btn-sm btn-outline-primary">
                                                    Lire <i class="bi bi-arrow-right ms-1"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-0">Aucune annonce récente</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endsection
