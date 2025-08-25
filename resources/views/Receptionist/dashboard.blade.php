@extends('layouts.app')

@section('title', 'Receptionist Dashboard')

@section('content')
<h1>Receptionist Dashboard</h1>

<div class="row g-3">
    {{-- Cards --}}
    @if(isset($patientsCount) || isset($appointmentsCount))
        @include('partials.cards', [
            'patientsCount' => $patientsCount ?? 0,
            'appointmentsCount' => $appointmentsCount ?? 0
        ])
    @else
        <p>No data available for dashboard cards.</p>
    @endif
</div>
@endsection
