@extends('layouts.app')

@section('content')
<h1>Doctor Dashboard</h1>

<div class="row g-3">
    {{-- Cards --}}
    @if(isset($patientsCount))
        @include('partials.cards', ['patientsCount' => $patientsCount])
    @else
        <p>No patients count available.</p>
    @endif
</div>

{{-- Patient List --}}
@if(isset($patients) && $patients->isNotEmpty())
    @include('partials.patient-list', ['patients' => $patients])
@else
    <p>No patients available.</p>
@endif

{{-- Appointment Schedule --}}
@if(isset($schedule) && $schedule->isNotEmpty())
    <h3>Appointment Schedule</h3>
    <ul>
        @foreach($schedule as $date => $appointmentsOnDate)
            <li>
                <strong>{{ $date }}</strong>
                <ul>
                    @foreach($appointmentsOnDate as $appointment)
                        <li>{{ $appointment->patient->name ?? 'Unknown Patient' }} at {{ $appointment->appointment_time ?? 'N/A' }}</li>
                    @endforeach
                </ul>
            </li>
        @endforeach
    </ul>
@else
    <p>No appointments scheduled.</p>
@endif

@endsection
