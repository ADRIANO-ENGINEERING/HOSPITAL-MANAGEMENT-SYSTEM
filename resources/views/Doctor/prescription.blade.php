@extends('layouts.app')

@section('title', 'Write Prescription')

@section('content')
<h1>Write Prescription for {{ $patient->name }}</h1>
<form action="{{ route('prescriptions.store', $patient->id) }}" method="POST">
  @csrf
  <div class="mb-3">
    <label>Medicine</label>
    <input type="text" name="medicine" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Dosage</label>
    <input type="text" name="dosage" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Notes</label>
    <textarea name="notes" class="form-control"></textarea>
  </div>
  <button type="submit" class="btn btn-success">Save Prescription</button>
</form>
@endsection
