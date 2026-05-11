@extends('layouts.app')

@section('title', 'Mon Espace - EduGest')

@section('sidebar')
<div class="col-md-2 bg-dark text-white min-vh-100 p-3">
    <h4 class="text-center mb-4">EduGest</h4>
    <hr>
    <ul class="nav flex-column">
        <li class="nav-item mb-2"><a href="{{ route('etudiant.dashboard') }}" class="nav-link text-white active">📊 Dashboard</a></li>
    </ul>
</div>
@endsection

@section('content')
<div class="container-fluid">
    <h2>Bienvenue, {{ auth()->user()->name }}</h2>

    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5>Mes Notes</h5>
                </div>
                <div class="card-body">
                    @if($notes->count() > 0)
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Matière</th>
                                    <th>Type</th>
                                    <th>Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($notes as $note)
                                <tr>
                                    <td>{{ $note->cours->matiere->nom }}</td>
                                    <td>{{ $note->type }}</td>
                                    <td><strong>{{ $note->note }}/20</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p>Aucune note disponible pour le moment.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-warning">
                    <h5>Emploi du Temps</h5>
                </div>
                <div class="card-body">
                    @if($emplois->count() > 0)
                        <ul class="list-group">
                            @foreach($emplois as $emp)
                            <li class="list-group-item">
                                <strong>{{ $emp->jour }}</strong><br>
                                {{ $emp->heure_debut }} - {{ $emp->heure_fin }}<br>
                                <small>{{ $emp->cours->matiere->nom }}</small>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p>Aucun cours programmé.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
