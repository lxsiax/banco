<x-app-layout>
    <p><strong>Número de cuenta:</strong> {{ $cuenta->numero }}</p>
    <p><strong>DNI del titular de la cuenta:</strong> {{ $cuenta->cliente->dni }}</p>
    <p><strong>Saldo actual:</strong> {{ $saldo }}</p>
    <p><strong>Movimientos:</strong></p>
    <table class="table">
        <thead>
            <th>Número movimiento</th>
            <th>Importe</th>
            <th>Saldo parcial</th>
            <th>Fecha</th>
            <th>Concenpto</th>
        </thead>
        <tbody>
            @foreach ($movimientos as $movimiento)
            <tr>
                <td>{{ $movimiento->numero }}</td>
                <td>{{ $movimiento->importe }}</td>
                <td>{{ $movimiento->saldo_parcial }}</td>
                <td>{{ $movimiento->fecha }}</td>
                <td>{{ $movimiento->concepto}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <p><strong>Agregar nuevo movimiento</strong></p>
    <form action="{{ route('cuentas.agregar_movimiento', $cuenta) }}" method="POST">
        @csrf
        <label for="numero">
            <span>Número de movimiento:</span>
            <input type="text" name="numero" id="numero">
        </label><br>
        <label for="importe">
            <span>Importe:</span>
            <input type="text" name="importe" id="importe">
        </label><br>    
         <label for="concepto">
            <span>Concepto:</span>
            <input type="text" name="concepto" id="concepto">
        </label><br><br>
        <button type="submit">Agregar movimiento</button>
    </form>

</x-app-layout>