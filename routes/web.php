<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ruta GET principal que lanza la vista del blog al ingresar la raíz
| del proyecto (pe. blogusap.com).
|
*/

Route::get('/', [BlogController::class, 'index'])->name('blog.index');
