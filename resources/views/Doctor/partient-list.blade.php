@extends('layouts.app')

@section('title', 'Patients')

@section('content')
<h1>My Patients</h1>
@include('partials.tables', ['data' => $patients])
@endsection
@include('partials.patient-details', ['doctors' => $doctors, 'patients' => $patients])
@include('partials.patient-form', ['doctors' => $doctors, 'patients' => $patients])
@include('partials.patient-schedule', ['schedule' => $schedule])
@include('partials.patient-list', ['patients' => $patients])