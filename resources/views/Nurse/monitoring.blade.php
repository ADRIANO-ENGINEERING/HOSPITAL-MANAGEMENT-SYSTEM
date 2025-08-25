@extends('layouts.app')

@section('title', 'Patient Monitoring')

@section('content')
<h1>Monitor Patients</h1>
@include('partials.tables', ['data' => $patients])
@endsection
@include('partials.monitoring-form', ['patients' => $patients, 'nurses' => $nurses])
@include('partials.monitoring-schedule', ['schedule' => $schedule])
@include('partials.monitoring-details', ['monitoringDetails' => $monitoringDetails])
@include('partials.monitoring-history', ['history' => $history])
@include('partials.monitoring-reports', ['reports' => $reports])
@include('partials.monitoring-notifications', ['notifications' => $notifications])
@include('partials.monitoring-actions', ['actions' => $actions])
@include('partials.monitoring-summary', ['summary' => $summary])
@include('partials.monitoring-charts', ['charts' => $charts])
@include('partials.monitoring-logs', ['logs' => $logs])
@include('partials.monitoring-analytics', ['analytics' => $analytics])
@include('partials.monitoring-feedback', ['feedback' => $feedback])
@include('partials.monitoring-resources', ['resources' => $resources])
@include('partials.monitoring-guidelines', ['guidelines' => $guidelines])
@include('partials.monitoring-updates', ['updates' => $updates])
@include('partials.monitoring-support', ['support' => $support])    