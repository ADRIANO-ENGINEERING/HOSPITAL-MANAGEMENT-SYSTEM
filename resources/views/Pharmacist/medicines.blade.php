@extends('layouts.app')

@section('title', 'Manage Medicines')

@section('content')
<h1>Medicines Inventory</h1>
@include('partials.tables', ['data' => $medicines])
@endsection
@include('partials.medicine-form', ['medicines' => $medicines])
@include('partials.medicine-schedule', ['schedule' => $schedule])
@include('partials.medicine-details', ['medicines' => $medicines])
@include('partials.medicine-stock', ['stock' => $stock])
@include('partials.medicine-orders', ['orders' => $orders])
@include('partials.medicine-reports', ['reports' => $reports])
@include('partials.medicine-notifications', ['notifications' => $notifications])
@include('partials.medicine-actions', ['actions' => $actions])
@include('partials.medicine-summary', ['summary' => $summary])
@include('partials.medicine-charts', ['charts' => $charts])     