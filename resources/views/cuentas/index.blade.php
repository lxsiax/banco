<x-app-layout>
    <table class="table">
        <thead>
            <th>Número de cuenta</th>
            <th>DNI titular</th>
        </thead>
        <tbody>
            @foreach ($cuentas as $cuenta)
                <tr>
                    <td><a href="{{ route('cuentas.show', $cuenta) }}">{{ $cuenta->numero }}</a></td>
                    <td>{{ $cuenta->cliente->dni}}</td>
                    <td><a href="{{ route('cuentas.edit', $cuenta) }}">Modificar</a></td>
                    <td>
                        <form action="{{ route('cuentas.destroy', $cuenta) }}" method="POST">
                            @csrf
                            @method ('DELETE')
                            <button type="submit">Borrar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app-layout>