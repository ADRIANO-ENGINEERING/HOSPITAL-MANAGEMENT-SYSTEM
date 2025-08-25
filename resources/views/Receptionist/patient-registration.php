@extends('layouts.app')

@section('title', 'Register Patient')

@section('content')
<h1>Patient Registration</h1>
<form action="{{ route('patients.store') }}" method="POST">
  @csrf
  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Phone</label>
    <input type="text" name="phone" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Date of Birth</label>
    <input type="date" name="dob" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Register Patient</button>
</form>
@endsection
