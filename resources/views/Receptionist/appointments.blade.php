@extends('layouts.app')

@section('title', 'Appointments')

@section('content')
<h1>Appointments</h1>
@include('partials.tables', ['data' => $appointments])
@endsection
@include('partials.appointment-form', ['doctors' => $doctors, 'patients' => $patients])
@include('partials.appointment-schedule', ['schedule' => $schedule])