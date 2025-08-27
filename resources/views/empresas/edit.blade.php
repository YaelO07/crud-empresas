@extends('layouts.app')
@section('title','Editar empresa')

@section('content')
  <h1 class="h3 mb-3">Editar empresa</h1>
  <form action="{{ route('empresas.update', $empresa) }}" method="POST">
    @csrf
    @method('PUT')
    @include('empresas._form', ['empresa' => $empresa])
  </form>
@endsection