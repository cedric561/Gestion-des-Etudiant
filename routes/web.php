<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// ====================== PAGE D'ACCUEIL ======================
Route::get('/', function () {
    return view('welcome');
})->name('accueil');

// ====================== AUTHENTIFICATION ======================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// ====================== ESPACE ADMINISTRATEUR ======================
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
             ->name('admin.dashboard');

        // Gestion des Années Académiques
        Route::get('/annees', [App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'index'])
             ->name('admin.annees.index');
        Route::post('/annees', [App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'store'])
             ->name('admin.annees.store');
        Route::post('/annee/active', [App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'setActive'])
             ->name('admin.annee.active');

        // Ressources
        Route::resource('filieres', App\Http\Controllers\Admin\FiliereController::class)
             ->names('admin.filieres');

        Route::resource('classes', App\Http\Controllers\Admin\ClasseController::class)
             ->names('admin.classes');

        Route::resource('professeurs', App\Http\Controllers\Admin\ProfesseurController::class)
             ->names('admin.professeurs');

        Route::resource('etudiants', App\Http\Controllers\Admin\EtudiantController::class)
             ->names('admin.etudiants');

        Route::resource('matieres', App\Http\Controllers\Admin\MatiereController::class)
             ->names('admin.matieres');

        Route::resource('salles', App\Http\Controllers\Admin\SalleController::class)
             ->names('admin.salles');

        Route::resource('cours', App\Http\Controllers\Admin\CoursController::class)
             ->names('admin.cours');

        Route::resource('emplois', App\Http\Controllers\Admin\EmploiDuTempsController::class)
             ->names('admin.emplois');

        Route::resource('notes', App\Http\Controllers\Admin\NoteController::class)
             ->names('admin.notes');
    });

// ====================== ESPACE PROFESSEUR ======================

// ====================== ESPACE PROFESSEUR ======================
Route::prefix('professeur')
    ->middleware(['auth', 'professeur'])
    ->group(function () {

        Route::get('/dashboard', [App\Http\Controllers\Admin\ProfesseurController::class, 'dashboard'])
             ->name('professeur.dashboard');

        Route::get('/mes-cours', [App\Http\Controllers\Admin\ProfesseurController::class, 'mesCours'])
             ->name('professeur.cours.index');

        Route::get('/mes-etudiants', [App\Http\Controllers\Admin\ProfesseurController::class, 'mesEtudiants'])
             ->name('professeur.etudiants.index');

        Route::get('/emploi-du-temps', [App\Http\Controllers\Admin\ProfesseurController::class, 'emploiDuTemps'])
             ->name('professeur.emploi.index');

        // Gestion des notes
        Route::get('/notes/create', [App\Http\Controllers\Admin\NoteController::class, 'createForProf'])
             ->name('professeur.notes.create');

        Route::get('/mes-notes', [App\Http\Controllers\Admin\NoteController::class, 'mesNotes'])
            ->name('professeur.notes.index');

        Route::post('/notes', [App\Http\Controllers\Admin\NoteController::class, 'storeForProf'])
             ->name('professeur.notes.store');
    });


// ====================== ESPACE ÉTUDIANT ======================
Route::prefix('etudiant')
    ->middleware(['auth', 'etudiant'])
    ->group(function () {

        Route::get('/dashboard', [App\Http\Controllers\Admin\EtudiantController::class, 'dashboard'])
             ->name('etudiant.dashboard');

        Route::get('/mes-notes', [App\Http\Controllers\Admin\EtudiantController::class, 'mesNotes'])
             ->name('etudiant.notes.index');

        Route::get('/emploi-du-temps', [App\Http\Controllers\Admin\EtudiantController::class, 'emploiDuTemps'])
             ->name('etudiant.emploi.index');

        Route::get('/mes-matieres', [App\Http\Controllers\Admin\EtudiantController::class, 'mesMatieres'])
             ->name('etudiant.matieres.index');

        Route::get('/mes-informations', [App\Http\Controllers\Admin\EtudiantController::class, 'mesInformations'])
             ->name('etudiant.informations');
    });
