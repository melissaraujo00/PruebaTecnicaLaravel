@props(['clientes', 'buscar' => ''])

<div class="table-responsive bg-white p-3 shadow-sm rounded">

    <div class="row mb-3">
        <div class="col-md-6 col-lg-4">
            <form action="{{ route('clientes.index') }}" method="GET" class="d-flex">
                <input type="text" name="buscar" class="form-control me-2" placeholder="Buscar por nombre o documento..." value="{{ $buscar }}">
                <button type="submit" class="btn btn-outline-secondary">Buscar</button>
                @if($buscar)
                    <a href="{{ route('clientes.index') }}" class="btn btn-link text-danger ms-2 text-decoration-none">Limpiar</a>
                @endif
            </form>
        </div>
    </div>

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
            @forelse($clientes as $c)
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
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">No se encontraron clientes</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-end mt-3">
        {{ $clientes->links() }}
    </div>
</div>
