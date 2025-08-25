@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit User</h2>
    <form method="POST" action="{{ route('users.update',$user) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Name</label>
            <input name="name" class="form-control" value="{{ old('name',$user->name) }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input name="email" type="email" class="form-control" value="{{ old('email',$user->email) }}">
        </div>
        <div class="mb-3">
            <label>New Password (optional)</label>
            <input name="password" type="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Confirm New Password</label>
            <input name="password_confirmation" type="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role_id" class="form-control">
                @foreach($roles as $r)
                    <option value="{{ $r->id }}" {{ $user->role_id==$r->id?'selected':'' }}>
                        {{ $r->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
