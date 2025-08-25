@extends('layouts.app')

@section('title', 'View Prescriptions')

@section('content')
<h1>Prescriptions</h1>
@include('partials.tables', ['data' => $prescriptions])
@endsection
@include('partials.prescription-form', ['doctors' => $doctors, 'patients' => $patients])
@include('partials.prescription-schedule', ['schedule' => $schedule])
@include('partials.prescription-details', ['prescriptions' => $prescriptions])  