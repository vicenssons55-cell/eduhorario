<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware(['auth', 'activo'])->group(function () {

    // Rutas personales
    Route::view('horario', 'horario.index')->name('horario');
    Route::get('horario/semana', fn() => view('horario.semana'))->name('horario.semana');
    Route::view('horario/base', 'horario.base')->name('horario.base');
    Route::view('notificaciones', 'notificaciones')->name('notificaciones');
    Route::view('perfil', 'perfil')->name('perfil');

    // Solo profesores
    Route::middleware(['rol:profesor'])->group(function () {

        Route::middleware(['permiso:ver_historial_horarios'])->group(function () {
            Route::view('horario/historial', 'horario.historial')->name('horario.historial');
        });

        // Gestión
        Route::prefix('gestion')->group(function () {
            Route::middleware(['permiso:crear_usuarios'])->group(function () {
                Route::view('usuarios', 'gestion.usuarios')->name('gestion.usuarios');
            });
            Route::middleware(['permiso:crear_cursos'])->group(function () {
                Route::view('cursos', 'gestion.cursos')->name('gestion.cursos');
            });
            Route::middleware(['permiso:crear_aulas'])->group(function () {
                Route::view('aulas', 'gestion.aulas')->name('gestion.aulas');
            });
            Route::middleware(['permiso:asignar_horario_base'])->group(function () {
                Route::view('horario-base', 'gestion.horario-base')->name('gestion.horario-base');
            });
            Route::middleware(['permiso:modificar_horario_ajeno'])->group(function () {
                Route::view('modificaciones', 'gestion.modificaciones')->name('gestion.modificaciones');
            });
            Route::middleware(['permiso:crear_eventos'])->group(function () {
                Route::view('eventos', 'gestion.eventos')->name('gestion.eventos');
                Route::view('dias-no-lectivos', 'gestion.dias-no-lectivos')->name('gestion.dias-no-lectivos');
            });
            Route::middleware(['permiso:conceder_permisos'])->group(function () {
                Route::view('permisos', 'gestion.permisos')->name('gestion.permisos');
            });
        });
    });
});

require __DIR__.'/settings.php';
