@extends('layouts.app')

@section('title', 'Medicine Details')

@section('content')
<div class="container">
    <h1 class="mb-4">Medicine Details</h1>

    <div class="card">
        <div class="card-header">
            {{ $medicine->name }}
        </div>
        <div class="card-body">
            <p><strong>Description:</strong> {{ $medicine->description }}</p>
            <p><strong>Stock:</strong> {{ $medicine->stock }}</p>
        </div>
    </div>

    <a href="{{ route('pharmacist.medicine.list') }}" class="btn btn-secondary mt-3">Back to List</a>
</div>
@endsection
