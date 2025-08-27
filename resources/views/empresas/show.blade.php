@extends('layouts.app')
@section('title','Detalle de empresa')

@section('content')
  <h1 class="h3 mb-3">Empresa #{{ $empresa->id }}</h1>

  <ul class="list-group mb-3">
    <li class="list-group-item"><strong>Nombre:</strong> {{ $empresa->nombre }}</li>
    <li class="list-group-item"><strong>Número de empleados:</strong> {{ $empresa->numero_empleados }}</li>
    <li class="list-group-item"><strong>Ubicación:</strong> {{ $empresa->ubicacion }}</li>
    <li class="list-group-item"><strong>Creada:</strong> {{ $empresa->created_at->format('Y-m-d H:i') }}</li>
  </ul>

  <a href="{{ route('empresas.edit',$empresa) }}" class="btn btn-primary">Editar</a>
  <a href="{{ route('empresas.index') }}" class="btn btn-secondary">Volver</a>
@endsection