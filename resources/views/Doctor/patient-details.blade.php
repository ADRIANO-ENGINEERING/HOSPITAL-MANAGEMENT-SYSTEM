@extends('layouts.app')

@section('title', 'Patient Details')

@section('content')
<h1>{{ $patient->name }} Details</h1>
<ul class="list-group mb-3">
  <li class="list-group-item">Email: {{ $patient->email }}</li>
  <li class="list-group-item">Phone: {{ $patient->phone }}</li>
  <li class="list-group-item">DOB: {{ $patient->dob }}</li>
</ul>

<h3>Prescriptions</h3>
@include('partials.tables', ['data' => $patient->prescriptions])
@endsection
@include('partials.prescription-form', ['doctors' => $doctors, 'patient' => $patient])