@extends('layouts.app')
@section('title', 'Delete Profile')

@section('content')
<div class="container">
    <h1>Delete Profile</h1>
    <p>Are you sure you want to delete your profile? This action cannot be undone.</p>
    <form action="{{ route('profile.delete') }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Yes, Delete My Profile</button>
        <a href="{{ route('profile.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
