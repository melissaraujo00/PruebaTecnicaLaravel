@props(['clientes'])

<div class="table-responsive bg-white p-3 shadow-sm rounded">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Documento</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $c)
                <tr>
                    <td>{{ $c->dui_nit }}</td>
                    <td>{{ $c->nombre }}</td>
                    <td>
                        @if($c->tipo_cliente == 1) Consumidor Final
                        @elseif($c->tipo_cliente == 2) Crédito Fiscal
                        @elseif($c->tipo_cliente == 3) Extranjero
                        @else Proveedor @endif
                    </td>
                    <td>
                        <a href="{{ route('clientes.show', $c->id_catalogo_cliente) }}" class="text-info me-2"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('clientes.edit', $c->id_catalogo_cliente) }}" class="text-primary me-2"><i class="fas fa-edit"></i></a>

                        <form action="{{ route('clientes.destroy', $c->id_catalogo_cliente) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link text-danger p-0 m-0 text-decoration-none"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
