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

    // Import des étudiants
    Route::get('/etudiants/import', [App\Http\Controllers\Admin\EtudiantController::class, 'importForm'])
         ->name('admin.etudiants.import.form');

    Route::post('/etudiants/import', [App\Http\Controllers\Admin\EtudiantController::class, 'import'])
         ->name('admin.etudiants.import');

    // Afficher le formulaire d'import des professeurs
    Route::get('/professeurs/import', [App\Http\Controllers\Admin\ProfesseurController::class, 'importForm'])
         ->name('admin.professeurs.importForm');

    // Traiter le fichier importé
    Route::post('/professeurs/import', [App\Http\Controllers\Admin\ProfesseurController::class, 'import'])
         ->name('admin.professeurs.import');

    // Afficher le formulaire d'import des salles
    Route::get('/salles/import', [App\Http\Controllers\Admin\SalleController::class, 'importForm'])
         ->name('admin.salles.importForm');

    // Traiter le fichier importé
    Route::post('/salles/import', [App\Http\Controllers\Admin\SalleController::class, 'import'])
         ->name('admin.salles.import');

    // Afficher le formulaire d'import des classes
    Route::get('/classes/import', [App\Http\Controllers\Admin\ClasseController::class, 'importForm'])
         ->name('admin.classes.importForm');

    // Traiter le fichier importé
    Route::post('/classes/import', [App\Http\Controllers\Admin\ClasseController::class, 'import'])
         ->name('admin.classes.import');


    // ====================== EMPLOIS DU TEMPS ======================
    Route::prefix('emplois')->name('admin.emplois.')->group(function () {

        Route::get('/', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'index'])
             ->name('index');                    // Liste des classes

        // Création de couverture
        Route::get('/couverture/create', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'couvertureCreate'])
             ->name('couverture.create');

        Route::post('/couverture', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'couvertureStore'])
             ->name('couverture.store');

        // Création de créneau
        Route::get('/create', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'create'])
             ->name('create');

        Route::post('/', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'store'])
             ->name('store');

        // Couverture d'une classe (liste des versions)
        Route::get('/classe/{classe}', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'showByClasse'])
             ->name('show-by-classe');

        // Affichage détaillé du timetable
        Route::get('/timetable/{emploi}', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'timetable'])
             ->name('timetable');

        // Activation & Suppression
        Route::post('/{emploi}/activate', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'activate'])
             ->name('activate');

        Route::delete('/{emploi}', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'destroy'])
             ->name('destroy');
    });


    // Années académiques
    Route::get('/annees', [App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'index'])
         ->name('admin.annees.index');
    Route::post('/annees', [App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'store'])
         ->name('admin.annees.store');
    Route::post('/annee/active', [App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'setActive'])
         ->name('admin.annee.active');

    // Ressources principales
    Route::resource('filieres', App\Http\Controllers\Admin\FiliereController::class)->names('admin.filieres');

    Route::resource('classes', App\Http\Controllers\Admin\ClasseController::class)
         ->names('admin.classes')
         ->parameters(['classes' => 'classe']); // ✅ correction : évite l'erreur UrlGenerationException

    Route::resource('professeurs', App\Http\Controllers\Admin\ProfesseurController::class)->names('admin.professeurs');
    Route::resource('matieres', App\Http\Controllers\Admin\MatiereController::class)->names('admin.matieres');
    Route::resource('salles', App\Http\Controllers\Admin\SalleController::class)->names('admin.salles');
    Route::resource('cours', App\Http\Controllers\Admin\CoursController::class)->names('admin.cours')->parameters(['cours' => 'cour']);
    Route::resource('admins', App\Http\Controllers\Admin\AdminController::class)->names('admin.admins')->only(['index', 'create', 'store', 'destroy']);

    // ====================== ÉTUDIANTS (Années → Classes → Étudiants) ======================
    Route::get('/etudiants', [App\Http\Controllers\Admin\EtudiantController::class, 'indexByAnnee'])
         ->name('admin.etudiants.index');

    Route::get('/etudiants/annees', [App\Http\Controllers\Admin\EtudiantController::class, 'indexByAnnee'])
         ->name('admin.etudiants.by-annee');

    Route::get('/etudiants/annee/{annee}', [App\Http\Controllers\Admin\EtudiantController::class, 'classesByAnnee'])
         ->name('admin.etudiants.classes-by-annee');

    Route::get('/etudiants/classe/{classe}', [App\Http\Controllers\Admin\EtudiantController::class, 'etudiantsByClasse'])
         ->name('admin.etudiants.show-by-classe');

    // CRUD Étudiants
    Route::resource('etudiants', App\Http\Controllers\Admin\EtudiantController::class)
         ->names('admin.etudiants')
         ->except(['index']);

    // ====================== NOTES (ADMIN) ======================
    Route::get('/notes', [App\Http\Controllers\Admin\NoteController::class, 'index'])
         ->name('admin.notes.index');

    Route::get('/notes/classe/{classe}', [App\Http\Controllers\Admin\NoteController::class, 'notesByClasseAdmin'])
         ->name('admin.notes.show-by-classe');

    // Modification des créneaux
    Route::get('/creneaux/{creneau}/edit', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'editCreneau'])
         ->name('admin.creneaux.edit');

    Route::put('/creneaux/{creneau}', [App\Http\Controllers\Admin\EmploiDuTempsController::class, 'updateCreneau'])
         ->name('admin.creneaux.update');

});

// ====================== PROFESSEUR ======================
Route::prefix('professeur')->middleware(['auth', 'professeur'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\ProfesseurController::class, 'dashboard'])
         ->name('professeur.dashboard');

    Route::get('/mes-cours', [App\Http\Controllers\Admin\ProfesseurController::class, 'mesCours'])
         ->name('professeur.cours.index');
    Route::get('/mes-etudiants', [App\Http\Controllers\Admin\ProfesseurController::class, 'mesEtudiants'])
         ->name('professeur.etudiants.index');
    Route::get('/mes-etudiants/classe/{classe}', [App\Http\Controllers\Admin\ProfesseurController::class, 'etudiantsByClasse'])
        ->name('professeur.etudiants.show-by-classe');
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
    Route::delete('/notes/{note}', [App\Http\Controllers\Admin\NoteController::class, 'destroyForProf'])
         ->name('professeur.notes.destroy');
    Route::get('/notes/{note}/edit', [App\Http\Controllers\Admin\NoteController::class, 'editForProf'])
         ->name('professeur.notes.edit');

    Route::put('/notes/{note}', [App\Http\Controllers\Admin\NoteController::class, 'updateForProf'])
         ->name('professeur.notes.update');

    Route::get('/evaluations', [App\Http\Controllers\Admin\NoteController::class, 'mesEvaluations'])
         ->name('professeur.evaluations.index');

    Route::get('/evaluations/create', [App\Http\Controllers\Admin\NoteController::class, 'createEvaluation'])
         ->name('professeur.evaluations.create');

    Route::post('/evaluations', [App\Http\Controllers\Admin\NoteController::class, 'storeEvaluation'])
         ->name('professeur.evaluations.store');

    Route::get('/notes/saisir', [App\Http\Controllers\Admin\NoteController::class, 'saisirNotes'])
         ->name('professeur.notes.saisir');

    Route::get('/notes/evaluation/{evaluation}/saisir', [App\Http\Controllers\Admin\NoteController::class, 'createNoteForEvaluation'])
         ->name('professeur.notes.create-for-evaluation');

    Route::post('/notes/evaluation/{evaluation}', [App\Http\Controllers\Admin\NoteController::class, 'storeNoteForEvaluation'])
         ->name('professeur.notes.store-for-evaluation');

    Route::get('/notes/evaluation/{evaluation}/show', [App\Http\Controllers\Admin\NoteController::class, 'showNotes'])
         ->name('professeur.notes.show');

    Route::patch('/evaluations/{evaluation}/publish', [App\Http\Controllers\Admin\NoteController::class, 'publishEvaluation'])
         ->name('professeur.evaluations.publish');

    Route::delete('/evaluations/{evaluation}', [App\Http\Controllers\Admin\NoteController::class, 'destroyEvaluation'])
         ->name('professeur.evaluations.destroy');

    Route::put('/evaluations/{evaluation}/toggle-publish', [App\Http\Controllers\Admin\NoteController::class, 'togglePublish'])
        ->name('professeur.evaluations.toggle-publish');
});


// ====================== ESPACE ÉTUDIANT ======================
Route::prefix('etudiant')->middleware(['auth', 'etudiant'])->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\Admin\EtudiantController::class, 'dashboard'])
         ->name('etudiant.dashboard');

    Route::get('/mes-notes', [App\Http\Controllers\Admin\NoteController::class, 'mesNotes'])
         ->name('etudiant.notes.index');

    Route::get('/mes-notes/semestre/{semestre}', [App\Http\Controllers\Admin\NoteController::class, 'mesNotesParSemestre'])
         ->name('etudiant.notes.par-semestre');

    Route::get('/emploi-du-temps', [App\Http\Controllers\Admin\EtudiantController::class, 'emploiDuTemps'])
         ->name('etudiant.emploi.index');

});
