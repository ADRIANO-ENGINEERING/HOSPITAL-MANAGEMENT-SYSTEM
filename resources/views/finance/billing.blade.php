@extends('layouts.app')

@section('title', 'Billing')

@section('content')
<h1>Billing</h1>
@include('partials.tables', ['data' => $bills])
@endsection
@include('partials.billing-form', ['bills' => $bills])
@include('partials.billing-schedule', ['schedule' => $schedule])
@include('partials.billing-details', ['bills' => $bills])
@include('partials.billing-payments', ['payments' => $payments])    