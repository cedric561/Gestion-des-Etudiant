<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// ====================== AUTH ======================
Route::get('/', function () { return redirect('/login'); });

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// ====================== ADMIN ======================
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
         ->name('admin.dashboard');

    // Années académiques
    Route::get('/annees', [App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'index'])
         ->name('admin.annees.index');
    Route::post('/annees', [App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'store'])
         ->name('admin.annees.store');
    Route::post('/annee/active', [App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'setActive'])
         ->name('admin.annee.active');

    // Ressources principales
    Route::resource('filieres', App\Http\Controllers\Admin\FiliereController::class)->names('admin.filieres');
    Route::resource('classes', App\Http\Controllers\Admin\ClasseController::class)->names('admin.classes');
    Route::resource('professeurs', App\Http\Controllers\Admin\ProfesseurController::class)->names('admin.professeurs');
    Route::resource('matieres', App\Http\Controllers\Admin\MatiereController::class)->names('admin.matieres');
    Route::resource('salles', App\Http\Controllers\Admin\SalleController::class)->names('admin.salles');
    Route::resource('cours', App\Http\Controllers\Admin\CoursController::class)->names('admin.cours');
    Route::resource('emplois', App\Http\Controllers\Admin\EmploiDuTempsController::class)->names('admin.emplois');
    Route::resource('admins', App\Http\Controllers\Admin\AdminController::class)->names('admin.admins')->only(['index', 'create', 'store', 'destroy']);

    // ====================== ÉTUDIANTS (avec filtre par année) ======================
    Route::get('/etudiants', [App\Http\Controllers\Admin\EtudiantController::class, 'indexByAnnee'])
         ->name('admin.etudiants.index');
    Route::get('/etudiants/create', [App\Http\Controllers\Admin\EtudiantController::class, 'create'])
         ->name('admin.etudiants.create');
    Route::get('/etudiants/annees', [App\Http\Controllers\Admin\EtudiantController::class, 'indexByAnnee'])
         ->name('admin.etudiants.by-annee');
    Route::get('/etudiants/annee/{annee}', [App\Http\Controllers\Admin\EtudiantController::class, 'etudiantsByAnnee'])
         ->name('admin.etudiants.show-by-annee');
    Route::resource('etudiants', App\Http\Controllers\Admin\EtudiantController::class)
         ->names('admin.etudiants')
         ->except(['index']);   // On exclut index car on utilise indexByAnnee

    // ====================== NOTES (ADMIN) ======================
    Route::get('/notes', [App\Http\Controllers\Admin\NoteController::class, 'index'])
         ->name('admin.notes.index');
    Route::get('/notes/classe/{classe}', [App\Http\Controllers\Admin\NoteController::class, 'notesByClasseAdmin'])
         ->name('admin.notes.show-by-classe');

    // ====================== EMPLOIS DU TEMPS (par classe) ======================
    Route::get('/emplois', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'index'])
         ->name('admin.emplois.index');
    Route::get('/emplois/classe/{classe}', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'showByClasse'])
         ->name('admin.emplois.by-classe');
});

// ====================== PROFESSEUR ======================
Route::prefix('professeur')->middleware(['auth', 'professeur'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\ProfesseurController::class, 'dashboard'])
         ->name('professeur.dashboard');

    Route::get('/mes-cours', [App\Http\Controllers\Admin\ProfesseurController::class, 'mesCours'])
         ->name('professeur.cours.index');
    Route::get('/mes-etudiants', [App\Http\Controllers\Admin\ProfesseurController::class, 'mesEtudiants'])
         ->name('professeur.etudiants.index');
    Route::get('/emploi-du-temps', [App\Http\Controllers\Admin\ProfesseurController::class, 'emploiDuTemps'])
         ->name('professeur.emploi.index');

    Route::get('/notes/create', [App\Http\Controllers\Admin\NoteController::class, 'createForProf'])
         ->name('professeur.notes.create');
    Route::post('/notes', [App\Http\Controllers\Admin\NoteController::class, 'storeForProf'])
         ->name('professeur.notes.store');
    Route::get('/mes-notes', [App\Http\Controllers\Admin\NoteController::class, 'mesNotes'])
         ->name('professeur.notes.index');
    Route::get('/notes/classe/{classe}', [App\Http\Controllers\Admin\NoteController::class, 'notesByClasse'])
         ->name('professeur.notes.show-by-classe');
});

// ====================== ÉTUDIANT ======================
Route::prefix('etudiant')->middleware(['auth', 'etudiant'])->group(function () {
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