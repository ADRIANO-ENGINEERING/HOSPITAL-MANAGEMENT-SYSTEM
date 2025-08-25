@extends('layouts.app')

@section('title', 'Upload Lab Results')

@section('content')
<h1>Upload Results for {{ $patient->name }}</h1>
<form action="{{ route('lab.results.store', $patient->id) }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
    <label>Test Name</label>
    <input type="text" name="test_name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Result File</label>
    <input type="file" name="result_file" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-success">Upload Result</button>
</form>
@endsection
@include('partials.lab-test-upload-form', ['patient' => $patient])
@include('partials.lab-test-upload-schedule', ['schedule' => $schedule])
@include('partials.lab-test-upload-details', ['tests' => $tests])   