<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AreasController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImagenesController;
use App\Http\Controllers\ProyectosController;
use App\Http\Controllers\UsuariosController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('/', [HomeController::class, 'index'])->name('home')->middleware('can:usuario');

Route::get('/proyectos', [ProyectosController::class, 'index'])->name('proyectos.index')->middleware('can:accesofull');
Route::get('/proyectos/new', [ProyectosController::class, 'create'])->name('proyectos.create')->middleware('can:accesofull');
Route::post('/proyectos/new', [ProyectosController::class, 'store'])->name('proyectos.store')->middleware('can:accesofull');
Route::get('/proyectos/{proyecto}', [ProyectosController::class, 'edit'])->name('proyectos.edit')->middleware('can:accesofull');
Route::get('/proyecto/{proyecto}', [ProyectosController::class, 'edit2'])->name('proyecto.edit')->middleware('can:usuario');
Route::post('/proyectos/{proyecto}', [ProyectosController::class, 'update'])->name('proyectos.update')->middleware('can:usuario');
Route::post('/proyectos/subir/{proyecto}', [ProyectosController::class, 'archivos'])->name('proyectos.archivos')->middleware('can:usuario');
// Route::delete('/proyectos/delete/{proyecto}', [ProyectosControsssller::class, 'archivosdelete'])->name('proyectos.delete');
Route::get('/proyectos/exportar/{proyecto}', [ProyectosController::class, 'exportPDF'])->name('proyectos.export')->middleware('can:usuario');
Route::get('/proyectos/print/todos', [ProyectosController::class, 'printPDF'])->name('proyectos.print')->middleware('can:usuario');
Route::get('/misproyectos', [ProyectosController::class, 'misproyectos'])->name('proyectos.misproyectos')->middleware('can:usuario');

Route::get('/areas', [AreasController::class, 'index'])->name('areas.index')->middleware('can:accesofull');
Route::get('/areas/new', [AreasController::class, 'create'])->name('areas.create')->middleware('can:accesofull');
Route::post('/areas/new', [AreasController::class, 'store'])->name('areas.store')->middleware('can:accesofull');
Route::get('/areas/{area}', [AreasController::class, 'edit'])->name('areas.edit')->middleware('can:accesofull');
Route::post('/areas/{area}', [AreasController::class, 'update'])->name('areas.update')->middleware('can:accesofull');
Route::get('/areas/delete/{area}', [AreasController::class, 'destroy'])->name('areas.destroy')->middleware('can:accesofull');

Route::get('/areas/{area}/{user}', [AreasController::class, 'addusers'])->name('areas.user')->middleware('can:accesofull');
Route::get('/areas/delete/{area}/{user}', [AreasController::class, 'deleteuser'])->name('areas.userdelete')->middleware('can:accesofull');

Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios.index')->middleware('can:accesofull');
Route::get('/usuarios/new', [UsuariosController::class, 'create'])->name('usuarios.create')->middleware('can:accesofull');
Route::post('/usuarios/new', [UsuariosController::class, 'store'])->name('usuarios.store')->middleware('can:accesofull');
Route::get('/usuarios/{usuario}', [UsuariosController::class, 'edit'])->name('usuarios.edit')->middleware('can:accesofull');
Route::post('/usuarios/{usuario}', [UsuariosController::class, 'update'])->name('usuarios.update')->middleware('can:accesofull');
Route::get('/perfil/{usuario}', [UsuariosController::class, 'perfil'])->name('usuarios.perfil')->middleware('can:usuario');
Route::post('/perfil/{usuario}', [UsuariosController::class, 'update'])->name('usuarios.perfilupdate')->middleware('can:usuario');
Route::get('/usuarios/estado/{usuario}', [UsuariosController::class, 'destroy'])->name('usuarios.destroy')->middleware('can:accesofull');


Route::get('/administradores', [AdminController::class, 'index'])->name('administradores.index')->middleware('can:accesofull');
Route::get('/administradores/add/{user}', [AdminController::class, 'store'])->name('administradores.store')->middleware('can:accesofull');
Route::get('/administradores/delete/{user}', [AdminController::class, 'destroy'])->name('administradores.destroy')->middleware('can:accesofull');

Route::get('/datosimg', [ImagenesController::class, 'images'])->name('administradores.images')->middleware('can:accesofull');
Route::post('/datosimg/new', [ImagenesController::class, 'imagesup'])->name('administradores.imagesup')->middleware('can:accesofull');

