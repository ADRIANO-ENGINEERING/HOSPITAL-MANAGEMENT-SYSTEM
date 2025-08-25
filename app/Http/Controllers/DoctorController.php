<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Prescription;

class DoctorController extends Controller
{
    public function dashboard()
    {
        // Count all patients
        $patientsCount = Patient::count();

        // Fetch all patients
        $patients = Patient::all();

        // Get the currently logged-in doctor
        $doctor = Doctor::where('user_id', auth()->id())->first();

        // Appointments for the logged-in doctor
        $appointments = $doctor ? Appointment::where('doctor_id', $doctor->id)->get() : collect();

        // Prescriptions by the logged-in doctor
        $prescriptions = $doctor ? Prescription::where('doctor_id', $doctor->id)->get() : collect();

        // Schedule grouped by appointment date
        $schedule = $appointments->groupBy('appointment_date');

        return view('Doctor.dashboard', compact(
            'patientsCount',
            'patients',
            'doctor',
            'appointments',
            'prescriptions',
            'schedule'
        ));
    }

    public function patients()
    {
        $patients = Patient::all();
        return view('Doctor.patient-list', compact('patients'));
    }

    public function patientDetails($id)
    {
        $patient = Patient::findOrFail($id);
        return view('Doctor.patient-details', compact('patient'));
    }

    public function writePrescription(Request $request, $patient_id)
    {
        $request->validate([
            'medicine' => 'required',
            'dosage' => 'required',
            'notes' => 'nullable'
        ]);

        Prescription::create([
            'patient_id' => $patient_id,
            'doctor_id' => auth()->id(),
            'medicine' => $request->medicine,
            'dosage' => $request->dosage,
            'notes' => $request->notes
        ]);

        return redirect()->back()->with('success', 'Prescription Added Successfully');
    }
}
