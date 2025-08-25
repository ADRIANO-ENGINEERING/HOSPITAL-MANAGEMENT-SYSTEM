@extends('layouts.app')

@section('title', 'Nurse Dashboard')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Nurse Dashboard</h1>

    {{-- Dashboard Cards --}}
    <div class="row mb-4">
        @if(isset($patientsCount))
            <div class="col-md-3">
                <div class="card text-center bg-primary text-white">
                    <div class="card-body">
                        <h3>{{ $patientsCount }}</h3>
                        <p>Total Patients</p>
                        <a href="{{ route('nurse.patient.list') }}" class="btn btn-light btn-sm mt-2">View Patients</a>
                    </div>
                </div>
            </div>
        @else
            <p>No patients count available.</p>
        @endif

        @if(isset($appointmentsCount))
            <div class="col-md-3">
                <div class="card text-center bg-success text-white">
                    <div class="card-body">
                        <h3>{{ $appointmentsCount }}</h3>
                        <p>Total Appointments</p>
                    </div>
                </div>
            </div>
        @else
            <p>No appointments count available.</p>
        @endif

        <div class="col-md-3">
            <div class="card text-center bg-warning text-white">
                <div class="card-body">
                    <h3>0</h3>
                    <p>Pending Tasks</p>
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

    {{-- Profile Link --}}
   <a href="{{ route('profile.show', Auth::user()->id) }}" class="btn btn-outline-primary">
    <i class="bi bi-person-circle"></i> My Profile
</a>


    {{-- Recent Patients Table --}}
    @if(isset($recentPatients) && $recentPatients->isNotEmpty())
        <h4>Recent Patients</h4>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Date of Birth</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentPatients as $patient)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $patient->name }}</td>
                        <td>{{ $patient->phone }}</td>
                        <td>{{ $patient->dob }}</td>
                        <td>
                            <a href="{{ route('nurse.patient.details', $patient->id) }}" class="btn btn-info btn-sm">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No recent patients available.</p>
    @endif
</div>
@endsection
