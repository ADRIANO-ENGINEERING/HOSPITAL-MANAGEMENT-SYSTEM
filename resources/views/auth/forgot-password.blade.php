@extends('layouts.guest-app')

@section('title', 'Reset Password')

@section('content')
<div class="container py-5" style="max-width: 400px;">
  <h2 class="mb-4 text-center">Reset Password</h2>
  <form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" class="form-control" name="email" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Send Password Reset Link</button>
    <p class="mt-3 text-center">
      Remembered your password? <a href="{{ route('login') }}">Login</a>
    </p>
  </form>
</div>
@endsection
