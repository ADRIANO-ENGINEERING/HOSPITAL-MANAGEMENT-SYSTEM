@extends('layouts.app')

@section('title', 'Finance Dashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">Finance Dashboard</h1>

    {{-- Dashboard Cards --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center bg-primary text-white">
                <div class="card-body">
                    <h3>{{ $patientsCount ?? 0 }}</h3>
                    <p>Patients</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <h3>{{ $doctorsCount ?? 0 }}</h3>
                    <p>Doctors</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-warning text-white">
                <div class="card-body">
                    <h3>{{ $nursesCount ?? 0 }}</h3>
                    <p>Nurses</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-info text-white">
                <div class="card-body">
                    <h3>{{ $pharmacistsCount ?? 0 }}</h3>
                    <p>Pharmacists</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Finance Cards --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <h3>{{ $paymentsCount ?? 0 }}</h3>
                    <p>Payments</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-danger text-white">
                <div class="card-body">
                    <h3>{{ $billsCount ?? 0 }}</h3>
                    <p>Bills</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-dark text-white">
                <div class="card-body">
                    <h3>{{ $reportsCount ?? 0 }}</h3>
                    <p>Reports</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-secondary text-white">
                <div class="card-body">
                    <h3>{{ $notificationsCount ?? 0 }}</h3>
                    <p>Notifications</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Payments List --}}
    <h4>Recent Payments</h4>
    @if(isset($payments) && $payments->isNotEmpty())
        <table class="table table-bordered table-striped mb-4">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Patient</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $payment->patient->name ?? 'N/A' }}</td>
                        <td>{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No recent payments available.</p>
    @endif

    {{-- Bills List --}}
    <h4>Recent Bills</h4>
    @if(isset($bills) && $bills->isNotEmpty())
        <table class="table table-bordered table-striped mb-4">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Patient</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bills as $bill)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $bill->patient->name ?? 'N/A' }}</td>
                        <td>{{ number_format($bill->total, 2) }}</td>
                        <td>{{ ucfirst($bill->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No recent bills available.</p>
    @endif

    {{-- Reports --}}
    <h4>Reports</h4>
    @if(isset($reports) && $reports->isNotEmpty())
        <ul class="list-group mb-4">
            @foreach($reports as $report)
                <li class="list-group-item">
                    {{ $report->title }} - <small>{{ $report->created_at->format('d M Y') }}</small>
                </li>
            @endforeach
        </ul>
    @else
        <p>No reports available.</p>
    @endif

    {{-- Notifications --}}
    <h4>Notifications</h4>
    @if(isset($notifications) && $notifications->isNotEmpty())
        <ul class="list-group mb-4">
            @foreach($notifications as $note)
                <li class="list-group-item">
                    {{ $note->message }} <br>
                    <small class="text-muted">{{ $note->created_at->diffForHumans() }}</small>
                </li>
            @endforeach
        </ul>
    @else
        <p>No notifications available.</p>
    @endif

    {{-- Actions --}}
    <h4>Quick Actions</h4>
    @if(isset($actions) && !empty($actions))
        <div class="d-flex flex-wrap gap-2 mb-4">
            @foreach($actions as $action)
                <button class="btn btn-outline-primary">{{ $action }}</button>
            @endforeach
        </div>
    @endif

</div>
@endsection
