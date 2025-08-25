<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\LabTest;

class LabTechnicianController extends Controller
{
    public function dashboard()
    {
        // Get counts for cards
        $patientsCount = Patient::count();
        $doctorsCount  = Doctor::count();
        $testsCount    = LabTest::count();

        // Pass all to the view
        return view('lab.dashboard', compact('patientsCount', 'doctorsCount', 'testsCount'));
    }

    public function tests()
    {
        $tests = LabTest::all();
        return view('lab.lab-test', compact('tests'));
    }

    public function uploadResult(Request $request, $patient_id)
    {
        $request->validate([
            'test_name'   => 'required',
            'result_file' => 'required|file|mimes:pdf,jpg,png'
        ]);

        $fileName = time().'_'.$request->result_file->getClientOriginalName();
        $request->result_file->move(public_path('lab_results'), $fileName);

        LabTest::create([
            'patient_id'    => $patient_id,
            'technician_id' => auth()->id(),
            'test_name'     => $request->test_name,
            'result_file'   => $fileName
        ]);

        return redirect()->back()->with('success', 'Lab Result Uploaded');
    }
}
