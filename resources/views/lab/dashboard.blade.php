@extends('layouts.app')

@section('title', 'Lab Dashboard')

@section('content')
<h1>Lab Technician Dashboard</h1>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Patients</h5>
                <p class="card-text">{{ $patientsCount ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Doctors</h5>
                <p class="card-text">{{ $doctorsCount ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Tests</h5>
                <p class="card-text">{{ $testsCount ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
