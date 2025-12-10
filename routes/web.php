<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\MovimientoController;
use Illuminate\Support\Facades\Route;

/*Route::get('/', function (Request $request) {
    if($q = $request->query('cuenta')){
        $cuentas = Cuenta::all();
        $q->get();
        foreach($cuentas as $cuenta){
            if($cuenta->numero == $q){
                return redirect()->route('cuentas.show', $cuenta);
            }
        }
    }
});*/

Route::resource('clientes', ClienteController::class);
Route::resource('cuentas', CuentaController::class);
Route::resource('movimientos', MovimientoController::class);
Route::post('cuentas/{cuenta}/agregar_movimiento', [
    CuentaController::class, 'agregar_movimiento'
])->name('cuentas.agregar_movimiento');