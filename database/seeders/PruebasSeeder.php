<?php

namespace Database\Seeders;

use App\Models\User;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PruebasSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->environment('local')) {

        $cliente = DB::table('clientes')->insertgetId([
            'dni' => '33223322A',
            'nombre' => 'Violeta',
            'apellidos' => 'Ceballos Cuevas',
            'telefono' => '622330088',
        ]);

        $cuenta = DB::table('cuentas')->insertGetId([
            'numero' => '40392033',
            'cliente_id' => $cliente,
        ]);

        DB::table('movimientos')->insert([
            'numero' => 44232,
            'fecha' => '2020-05-02',
            'importe' => 20,
            'saldo_parcial' => 20, 
            'concepto' => 'Bizum',
            'cuenta_id' => $cuenta,
        ]);
    }
}}