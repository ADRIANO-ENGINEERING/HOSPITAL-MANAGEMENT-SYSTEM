{{-- resources/views/patients/patient.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Patient Dashboard</h1>
    <p>Welcome, {{ Auth::user()->name }}! This is your patient dashboard.</p>
</div>
@endsection
