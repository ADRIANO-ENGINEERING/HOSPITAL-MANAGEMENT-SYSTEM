@extends('layouts.app')

@section('title', 'Medicines List')

@section('content')
<div class="container">
    <h1 class="mb-4">Medicines List</h1>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Add New Medicine Button -->
    <div class="mb-3">
        <a href="{{ route('pharmacist.medicine.create') }}" class="btn btn-primary">Add New Medicine</a>
    </div>

    <!-- Medicines Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($medicines as $medicine)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $medicine->name }}</td>
                        <td>{{ $medicine->quantity }}</td>
                        <td>{{ number_format($medicine->price, 2) }}</td>
                        <td>
                            <a href="{{ route('pharmacist.medicine.show', $medicine->id) }}" class="btn btn-info btn-sm">View</a>
                            <a href="{{ route('pharmacist.medicine.edit', $medicine->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <!-- Delete Form -->
                            <form action="{{ route('pharmacist.medicine.destroy', $medicine->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this medicine?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No medicines found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
