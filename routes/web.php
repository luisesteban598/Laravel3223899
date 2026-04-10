<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;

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

Route::get('/sumar/{num1}/{num2}', [CalculatorController::class, 'sumar']);
Route::get('/restar/{num1}/{num2}', [CalculatorController::class, 'restar']);
Route::get('/multiplicar/{num1}/{num2}', [CalculatorController::class, 'multiplicar']);
Route::get('/dividir/{num1}/{num2}', [CalculatorController::class, 'dividir']);
Route::get('/cuadratica/{a}/{b}/{c}', [CalculatorController::class, 'cuadratica']);

Route::get('/areaCuadrado/{lado}', [CalculatorController::class, 'areaCuadrado']);
Route::get('/areaRectangulo/{base}/{altura}', [CalculatorController::class, 'areaRectangulo']);
Route::get('/areaTriangulo/{base}/{altura}', [CalculatorController::class, 'areaTriangulo']);
Route::get('/areaParalelogramo/{base}/{altura}', [CalculatorController::class, 'areaParalelogramo']);
Route::get('/areaCirculo/{radio}', [CalculatorController::class, 'areaCirculo']);
Route::get('/areaTrapecio/{baseMayor}/{baseMenor}/{altura}', [CalculatorController::class, 'areaTrapecio']);
