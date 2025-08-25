@extends('layouts.app')

@section('title', isset($medicine) ? 'Edit Medicine' : 'Add New Medicine')

@section('content')
<div class="container">
    <h1 class="mb-4">{{ isset($medicine) ? 'Edit Medicine' : 'Add New Medicine' }}</h1>

    {{-- Display Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ isset($medicine) ? route('pharmacist.medicine.update', $medicine->id) : route('pharmacist.medicine.store') }}" method="POST">
        @csrf
        @if(isset($medicine))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="name" class="form-label">Medicine Name</label>
            <input type="text" name="name" class="form-control" id="name" 
                   value="{{ old('name', $medicine->name ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" id="quantity" 
                   value="{{ old('quantity', $medicine->quantity ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price (Tsh)</label>
            <input type="number" step="0.01" name="price" class="form-control" id="price" 
                   value="{{ old('price', $medicine->price ?? '') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">
            {{ isset($medicine) ? 'Update Medicine' : 'Add Medicine' }}
        </button>
        <a href="{{ route('pharmacist.dashboard') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
