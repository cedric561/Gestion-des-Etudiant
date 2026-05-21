@extends('layouts.admin')

@section('title', 'Nouvelle Année Académique - MonEcole')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-calendar-plus"></i> Nouvelle Année Académique</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.annees.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-bold">Libellé de l'année académique <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="libelle"
                                   class="form-control form-control-lg"
                                   placeholder="Exemple : 2026-2027"
                                   required
                                   autofocus>
                            <small class="text-muted">Format recommandé : AnnéeDébut-AnnéeFin</small>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Cette année ne sera pas activée automatiquement. Vous pourrez l'activer plus tard.
                        </div>

                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn btn-success btn-lg px-5">
                                <i class="fas fa-save"></i> Créer l'Année Académique
                            </button>
                            <a href="{{ route('admin.annees.index') }}" class="btn btn-secondary btn-lg px-5">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
