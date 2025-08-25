@extends('layouts.app')

@section('title', 'Patient Details')

@section('content')
<div class="container">
    <h1 class="mb-4">Patient Details</h1>

    <div class="card">
        <div class="card-header">
            {{ $patient->name ?? 'N/A' }}
        </div>
        <div class="card-body">
            <p><strong>Age:</strong> {{ $patient->age ?? 'N/A' }}</p>
            <p><strong>Phone:</strong> {{ $patient->phone ?? 'N/A' }}</p>
            <p><strong>Gender:</strong> {{ $patient->gender ?? 'N/A' }}</p>
        </div>
    </div>

    <h3 class="mt-4">Appointments</h3>
    @if($patient->appointments->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Appointment Date</th>
                    <th>Time</th>
                    <th>Nurse</th>
                    <th>Doctor</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patient->appointments as $appointment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $appointment->appointment_date ?? 'N/A' }}</td>
                        <td>{{ $appointment->appointment_time ?? 'N/A' }}</td>
                        <td>{{ $appointment->nurse->name ?? 'N/A' }}</td>
                        <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No appointments found for this patient.</p>
    @endif

    <a href="{{ route('nurse.patients') }}" class="btn btn-secondary mt-3">Back to Patients List</a>
</div>
@endsection
