<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Cuenta;
use App\Models\Movimiento;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CuentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('cuentas.index',[
            'cuentas' => Cuenta::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cuentas.create', [
            'clientes' => Cliente::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => 'required|string|max:8|unique:cuentas,numero',
            'cliente_id' => 'required',
        ]);
        Cuenta::create($validated);
        return redirect()->route('cuentas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cuenta $cuenta)
    {   
        $saldoActual = $cuenta->movimientos->sum('importe');
        $movimientos = $cuenta->movimientos()->orderBy('fecha', 'asc')->get();
        return view('cuentas.show', [
            'cuenta' => $cuenta,
            'movimientos' => $movimientos,
            'saldo' => $saldoActual,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cuenta $cuenta)
    {
        return view('cuentas.edit', [
            'cuenta' => $cuenta,
            'clientes' => Cliente::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cuenta $cuenta)
    {
        $validated = $request->validate([
            'numero' => 'required|string|max:8|unique:cuentas,numero',
            'cliente_id' => 'required',
        ]);
        $cuenta->update($validated);
        return redirect()->route('cuentas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cuenta $cuenta)
    {
        $cuenta->delete();
        return redirect()->route('cuentas.index')->with('exito', 'Cuenta borrada correctamente');
    }

    public function agregar_movimiento(Cuenta $cuenta, Request $request) {
        Movimiento::create([
            'numero' => $request->numero,
            'fecha' => Carbon::now(),
            'importe' => $request->importe,
            'saldo_parcial' => $cuenta->movimientos->sum('importe')+ $request->importe,
            'concepto' => $request->concepto,
            'cuenta_id' => $cuenta->id,
        ]);
        return redirect()->route('cuentas.show', $cuenta)->with('exito', 'Movimiento agregado correctamente');
    }
}
