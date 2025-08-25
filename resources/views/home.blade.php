@extends('layouts.guest-app')

@section('title', 'Welcome to HMS')


@section('content')
  <div class="text-center">
    <h1>Welcome to Our Hospital Management System</h1>
    <p>Please login or register to access your dashboard.</p>
    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
    <a href="{{ route('register') }}" class="btn btn-success">Register</a>
  </div>
@endsection
