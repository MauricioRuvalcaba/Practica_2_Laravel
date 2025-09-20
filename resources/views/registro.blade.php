@extends('app.inicio')
@section('title')
Login
@endsection
@section('contenedor')
<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-lg p-4">
<form action="{{ route('hacer-registro') }}" method="POST">
  @csrf
    <div data-mdb-input-init class="form-outline mb-4">
    <input name="nombre" type="text" id="form2Example1" class="form-control @error('nombre') is-invalid @enderror"/>
    <label class="form-label" for="form2Example1">Nombre</label>
     @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

  </div>

  <!-- Email input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <input name="email" type="text" id="form2Example1" class="form-control @error('email') is-invalid @enderror" />
    <label class="form-label" for="form2Example1">Correo</label>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <!-- Password input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <input name="password" type="password" id="form2Example2" class="form-control @error('password') is-invalid @enderror"/>
    <label class="form-label" for="form2Example2">Password</label>
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>
  <!-- Password input -->
  <div data-mdb-input-init class="form-outline mb-4">
    <input name="password_confirmation" type="password" id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" />
    <label class="form-label" for="form2Example2">Confirmar Password</label>
    @error('password_confirmation')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>


  



  <!-- Submit button -->
  <button  type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb-4">Registrar</button>

  
  </div>
</form>
@endsection