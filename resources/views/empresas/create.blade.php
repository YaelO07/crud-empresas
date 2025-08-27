@extends('layouts.app')
@section('title','Nueva empresa')

@section('content')
  <h1 class="h3 mb-3">Nueva empresa</h1>
  <form action="{{ route('empresas.store') }}" method="POST">
    @csrf
    @include('empresas._form')
  </form>
@endsection