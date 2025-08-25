<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Nurse;
use App\Models\Pharmacist;
use App\Models\Payment;
use App\Models\Bill;
use App\Models\Report;
use App\Models\Notification;

class FinanceController extends Controller
{
    /**
     * Show the Finance Dashboard
     */
    public function dashboard()
    {
        return view('Finance.dashboard', [
            // Global counts
            'patientsCount'      => Patient::count(),
            'doctorsCount'       => Doctor::count(),
            'nursesCount'        => Nurse::count(),
            'pharmacistsCount'   => Pharmacist::count(),

            // Finance-specific counts
            'paymentsCount'      => Payment::count(),
            'billsCount'         => Bill::count(),
            'reportsCount'       => Report::count(),
            'notificationsCount' => Notification::count(),

            // Finance lists
            'payments'           => Payment::latest()->take(10)->get(),
            'bills'              => Bill::latest()->take(10)->get(),
            'reports'            => Report::latest()->take(5)->get(),
            'notifications'      => Notification::latest()->take(5)->get(),
            'actions'            => [
                'Generate Monthly Report',
                'Approve Pending Bills',
                'Review Transactions',
            ],
        ]);
    }
}
