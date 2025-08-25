@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="container">
    <h1>My Profile</h1>
    <p><strong>Name:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <a href="{{ route('profile.show', $user->id) }}" class="btn btn-info">View Details</a>
    <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
</div>
@endsection
