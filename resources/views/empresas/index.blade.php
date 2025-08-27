@extends('layouts.app')
@section('title','Listado de empresas')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Empresas</h1>
    <a href="{{ route('empresas.create') }}" class="btn btn-success">Nueva empresa</a>
  </div>

  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th># Empleados</th>
        <th>Ubicación</th>
        <th class="text-end">Acciones</th>
      </tr>
    </thead>
    <tbody>
      @forelse($empresas as $e)
        <tr>
          <td>{{ $e->id }}</td>
          <td>{{ $e->nombre }}</td>
          <td>{{ $e->numero_empleados }}</td>
          <td>{{ $e->ubicacion }}</td>
          <td class="text-end">
            <a href="{{ route('empresas.show',$e) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
            <a href="{{ route('empresas.edit',$e) }}" class="btn btn-sm btn-primary">Editar</a>
            <form action="{{ route('empresas.destroy',$e) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('¿Eliminar esta empresa?')">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-danger">Eliminar</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5">Sin registros.</td></tr>
      @endforelse
    </tbody>
  </table>

  {{ $empresas->links() }}
@endsection