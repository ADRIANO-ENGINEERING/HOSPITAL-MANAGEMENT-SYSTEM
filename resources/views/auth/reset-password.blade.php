@extends('layouts.guest-app')

@section('title', 'Reset Password')

@section('content')
<div class="container py-5" style="max-width: 400px;">
  <h2 class="mb-4 text-center">Set New Password</h2>
  <form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" class="form-control" name="email" value="{{ $email ?? old('email') }}" required>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">New Password</label>
      <input type="password" class="form-control" name="password" required>
    </div>
    <div class="mb-3">
      <label for="password_confirmation" class="form-label">Confirm Password</label>
      <input type="password" class="form-control" name="password_confirmation" required>
    </div>
    <button type="submit" class="btn btn-success w-100">Reset Password</button>
  </form>
</div>
@endsection
