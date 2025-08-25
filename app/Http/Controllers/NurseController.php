<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Appointment;

class NurseController extends Controller
{
    /**
     * Display Nurse Dashboard
     */
    public function dashboard()
    {
        // Count total patients and appointments
        $patientsCount = Patient::count();
        $appointmentsCount = Appointment::count();

        // Get recent 5 patients for quick overview
        $recentPatients = Patient::latest()->take(5)->get();

        return view('Nurse.dashboard', compact(
            'patientsCount', 
            'appointmentsCount', 
            'recentPatients'
        ));
    }

    /**
     * List all patients
     */
    public function patientList()
    {
        $patients = Patient::paginate(10); // paginate 10 per page
        return view('Nurse.patient-list', compact('patients'));
    }

    /**
     * Show patient details
     */
    public function patientDetails($id)
    {
        $patient = Patient::findOrFail($id);
        return view('Nurse.patient-details', compact('patient'));
    }
}
