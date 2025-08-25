@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<h1>Financial Reports</h1>
@include('partials.tables', ['data' => $reports])
@endsection
@include('partials.report-form', ['reports' => $reports])
@include('partials.report-schedule', ['schedule' => $schedule])
@include('partials.report-details', ['reports' => $reports])
@include('partials.report-summary', ['summary' => $summary])
@include('partials.report-charts', ['charts' => $charts])
@include('partials.report-notifications', ['notifications' => $notifications])
@include('partials.report-actions', ['actions' => $actions])
@include('partials.report-analytics', ['analytics' => $analytics])
@include('partials.report-feedback', ['feedback' => $feedback])
@include('partials.report-resources', ['resources' => $resources])  