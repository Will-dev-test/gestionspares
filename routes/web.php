<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EmplacementController;
use App\Http\Controllers\Admin\MaterielController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\SourceController;
use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Magasinier\DemandeController as MagasinierDemandeController;
use App\Http\Controllers\Magasinier\EntreeController as MagasinierEntreeController;
use App\Http\Controllers\Manager\DemandeController as ManagerDemandeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Technicien\DemandeController as TechnicienDemandeController;
use App\Models\Location;
use App\Models\Spare;
use App\Models\SpareRequest;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::bind('utilisateur', fn (string $id) => User::findOrFail($id));
Route::bind('demande', fn (string $id) => SpareRequest::findOrFail($id));
Route::bind('materiel', fn (string $id) => Spare::findOrFail($id));
Route::bind('emplacement', fn (string $id) => Location::findOrFail($id));

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('technicien/demandes')->name('technicien.demandes.')->middleware('role:technician,admin')->group(function () {
        Route::get('/', [TechnicienDemandeController::class, 'index'])->name('index');
        Route::get('/create', [TechnicienDemandeController::class, 'create'])->name('create');
        Route::post('/', [TechnicienDemandeController::class, 'store'])->name('store');
        Route::get('/{demande}', [TechnicienDemandeController::class, 'show'])->name('show');
        Route::post('/{demande}/reception', [TechnicienDemandeController::class, 'confirmerReception'])->name('reception');
    });

    Route::prefix('manager/demandes')->name('manager.demandes.')->middleware('role:manager,admin')->group(function () {
        Route::get('/historique', [ManagerDemandeController::class, 'historique'])->name('historique');
        Route::get('/historique/{demande}', [ManagerDemandeController::class, 'historiqueShow'])->name('historique.show');
        Route::get('/', [ManagerDemandeController::class, 'index'])->name('index');
        Route::get('/{demande}', [ManagerDemandeController::class, 'show'])->name('show');
        Route::post('/{demande}/valider', [ManagerDemandeController::class, 'valider'])->name('valider');
    });

    Route::prefix('magasinier/demandes')->name('magasinier.demandes.')->middleware('role:storekeeper,admin')->group(function () {
        Route::get('/', [MagasinierDemandeController::class, 'index'])->name('index');
        Route::get('/{demande}', [MagasinierDemandeController::class, 'show'])->name('show');
        Route::post('/{demande}/sortie', [MagasinierDemandeController::class, 'sortie'])->name('sortie');
    });

    Route::prefix('magasinier/entrees')->name('magasinier.entrees.')->middleware('role:storekeeper,admin')->group(function () {
        Route::get('/', [MagasinierEntreeController::class, 'index'])->name('index');
        Route::get('/create', [MagasinierEntreeController::class, 'create'])->name('create');
        Route::post('/', [MagasinierEntreeController::class, 'store'])->name('store');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('utilisateurs', UtilisateurController::class)->except(['show']);
        Route::resource('emplacements', EmplacementController::class)->except(['show']);
        Route::resource('sources', SourceController::class)->except(['show']);
        Route::resource('sites', SiteController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('materiels', MaterielController::class)->except(['show']);
    });

require __DIR__.'/auth.php';
