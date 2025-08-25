@extends('layouts.guest-app')

@section('title', 'Register')

@section('content')
<div class="container py-5" style="max-width: 500px;">
  <h2 class="mb-4 text-center">Register</h2>
  <form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="mb-3">
      <label for="name" class="form-label">Full Name</label>
      <input type="text" class="form-control" name="name" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" class="form-control" name="email" required>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" name="password" required>
    </div>
    <div class="mb-3">
      <label for="password_confirmation" class="form-label">Confirm Password</label>
      <input type="password" class="form-control" name="password_confirmation" required>
    </div>
    <button type="submit" class="btn btn-success w-100">Register</button>
    <p class="mt-3 text-center">
      Already have an account? <a href="{{ route('login') }}">Login</a>
    </p>
  </form>
</div>
@endsection
