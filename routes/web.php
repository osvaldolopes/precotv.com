<?php

use App\Http\Controllers\DepartamentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MercadorController;
use App\Http\Controllers\MercadorViewController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PublicityController;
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

//Route::verb('uri',         Controller::method)         ->name('route-name');
//O QUE E DIGITADO NA URI    CLASSE CONTROLE->FUNÇÃO     NOME DA ROTA   

//HOME
Route::get('/{dp_id}', [HomeController::class, 'home'])
    ->where('dp_id', '[0-9]+')
    ->name('home');

//LOGIN
Route::get('/', [UserController::class, 'login'])->name('login');
Route::get('/password', [UserController::class, 'password'])->name('password');
Route::get('/register', [UserController::class, 'register'])->name('register');
Route::post('/register', [UserController::class, 'registered'])->name('register.registered');

//PRODUCT
Route::get('/dashboard', [MercadorController::class, 'dashboard'])->name('dashboard');
Route::post('/dashboard/create', [ProductController::class, 'create'])->name('dashboard.create');
Route::get('/update', [ProductController::class, 'update'])->name('update');
Route::get('/tables', [MercadorViewController::class, 'tables'])->name('tables');
Route::delete('/tables/delete-selected', [ProductController::class, 'deleteSelected'])->name('tables.deleteSelected');

//PUBLICITY
// Cadastro
Route::get('/publicity', [PublicityController::class, 'publicity'])->name('publicity');
Route::post('/publicity/create', [PublicityController::class, 'create'])->name('publicity.create');
// Lista e exclusão
Route::get('/publicity/list', [PublicityController::class, 'list'])->name('publicity.list');
Route::delete('/publicity/{pub_id}', [PublicityController::class, 'destroy'])
    ->where('pub_id', '[0-9]+')
    ->name('publicity.destroy');
// Exibição nos monitores (carrossel por departamento, JSON de atualização e vídeo avulso)
Route::get('/publicity/video/{pub_id}', [PublicityController::class, 'video'])
    ->where('pub_id', '[0-9]+')
    ->name('publicity.video');
Route::get('/publicity/{dp_id}', [PublicityController::class, 'show'])
    ->where('dp_id', '[0-9]+')
    ->name('publicity.show');
Route::get('/publicity/{dp_id}/itens', [PublicityController::class, 'itens'])
    ->where('dp_id', '[0-9]+')
    ->name('publicity.itens');

//DEPARTAMENT
Route::get('/departament', [DepartamentController::class, 'departament'])->name('departament');
Route::post('/departament/create', [DepartamentController::class, 'create'])->name('departament.create');
Route::delete('/departament/{departamentId}', [DepartamentController::class, 'destroy'])->name('departament.destroy');


//LOGS DO SISTEMA
Route::get('/log', [MessageController::class, 'log'])->name('log');
Route::get('/executarpython', [MessageController::class, 'executarpython'])->name('executarpython');