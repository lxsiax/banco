<x-app-layout>
    <x-errores/>
    <form action="{{ route('cuentas.store')}}" method="POST">
        @csrf
        <label for="numero">
            <span>Número de cuenta</span>
            <input type="text" name="numero" id="numero">
        </label><br><br>
        <label for="cliente_id">
            <span>DNI del cliente</span>
            <select name="cliente_id" id="cliente_id">
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}">{{ $cliente->dni }}</option>
                @endforeach
            </select>
        </label><br><br>
        <button type="submit">Insertar cuenta</button>
    </form>
</x-app-layout>