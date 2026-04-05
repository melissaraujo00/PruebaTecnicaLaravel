<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\MunicipioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::resource('clientes', ClienteController::class);
Route::get('/municipios/departamento/{id}', [MunicipioController::class, 'getMunicipiosPorDepartamento'])
    ->name('municipios.por.departamento');
