<?php

use App\Http\Controllers\DocenteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    });
});

/*
|--------------------------------------------------------------------------
| RUTAS AUTENTICADAS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // Panel principal luego del login
    Route::get('/index', function () {
        return view('index');
    })->name('index');

    /*
    |--------------------------------------------------------------------------
    | PERFIL DE USUARIO
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

Route::middleware(['auth', 'role:admin|coordinador'])->group(function () {
    Route::prefix('docentes')->name('docentes.')->group(function () {
        Route::get('/', [DocenteController::class, 'index'])->name('index');
        Route::get('/crear', [DocenteController::class, 'create'])->name('create');
        Route::post('/', [DocenteController::class, 'store'])->name('store');
        Route::get('/{id}/editar', [DocenteController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DocenteController::class, 'update'])->name('update');
        Route::delete('/{id}', [DocenteController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__.'/auth.php';
