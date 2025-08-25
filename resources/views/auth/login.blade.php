@extends('layouts.guest-app')

@section('title', 'Login')

@section('content')
<div class="container py-5" style="max-width: 400px;">
  <h2 class="mb-4 text-center">Login</h2>
  <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" name="email" required autofocus>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" name="password" required>
    </div>
    <div class="mb-3 form-check">
      <input type="checkbox" class="form-check-input" name="remember">
      <label class="form-check-label">Remember Me</label>
    </div>
    <button type="submit" class="btn btn-primary w-100">Login</button>
    <p class="mt-3 text-center">
      Don't have an account? <a href="{{ route('register') }}">Register</a><br>
      <a href="{{ route('password.request') }}">Forgot Your Password?</a>
    </p>
  </form>
</div>
@endsection
