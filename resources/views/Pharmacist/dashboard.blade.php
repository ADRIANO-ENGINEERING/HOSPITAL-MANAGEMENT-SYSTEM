@extends('layouts.app')

@section('title', 'Pharmacist Dashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">Pharmacist Dashboard</h1>

    {{-- Dashboard Cards --}}
    <div class="row mb-4">
        @if(isset($medicinesCount))
            <div class="col-md-3">
                <div class="card text-center bg-primary text-white">
                    <div class="card-body">
                        <h3>{{ $medicinesCount }}</h3>
                        <p>Medicines</p>
                    </div>
                </div>
            </div>
        @else
            <p>No medicines count available.</p>
        @endif

        @if(isset($ordersCount))
            <div class="col-md-3">
                <div class="card text-center bg-success text-white">
                    <div class="card-body">
                        <h3>{{ $ordersCount }}</h3>
                        <p>Orders</p>
                    </div>
                </div>
            </div>
        @else
            <p>No orders count available.</p>
        @endif

        <div class="col-md-3">
            <div class="card text-center bg-warning text-white">
                <div class="card-body">
                    <h3>0</h3>
                    <p>Stock Alerts</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-info text-white">
                <div class="card-body">
                    <h3>0</h3>
                    <p>Reports</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Medicines List --}}
    @if(isset($medicines) && $medicines->isNotEmpty())
        <h4>Medicines List</h4>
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
                @foreach($medicines as $medicine)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $medicine->name }}</td>
                        <td>{{ $medicine->quantity }}</td>
                        <td>{{ number_format($medicine->price, 2) }}</td>
                        <td>
                            <a href="{{ route('pharmacist.medicine.show', $medicine->id) }}" class="btn btn-info btn-sm">View</a>
                            <a href="{{ route('pharmacist.medicine.edit', $medicine->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('pharmacist.medicine.destroy', $medicine->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No medicines available.</p>
    @endif

    <div class="mt-3">
        {{-- <a href="{{ route('pharmacist.medicine.create') }}" class="btn btn-primary">Add New Medicine</a> --}}
    </div>
</div>
@endsection
