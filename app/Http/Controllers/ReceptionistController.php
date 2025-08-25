<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Bill;

class ReceptionistController extends Controller
{
    public function dashboard()
    {
        $patientsCount = Patient::count();
        $appointmentsCount = Appointment::count();
        return view('Receptionist.dashboard', compact('patientsCount','appointmentsCount'));
    }

    public function registerPatient(Request $request)
    {
        $validated = $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:patients',
            'phone'=>'required',
            'dob'=>'required|date'
        ]);
        Patient::create($validated);
        return redirect()->back()->with('success','Patient Registered Successfully');
    }

    public function appointments()
    {
        $appointments = Appointment::all();
        return view('Receptionist.appointments', compact('appointments'));
    }

    public function createAppointment(Request $request)
    {
        $request->validate([
            'patient_id'=>'required',
            'doctor_id'=>'required',
            'appointment_date'=>'required|date'
        ]);
        Appointment::create($request->all());
        return redirect()->back()->with('success','Appointment Scheduled');
    }

    public function billing()
    {
        $bills = Bill::all();
        return view('Receptionist.billing', compact('bills'));
    }
}
