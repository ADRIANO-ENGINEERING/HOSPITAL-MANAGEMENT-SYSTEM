<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\Order;

class PharmacistController extends Controller
{
    // Dashboard view
    public function dashboard()
    {
        $medicinesCount = Medicine::count();
        $ordersCount = Order::count();

        // Fetch latest medicines for list
        $medicines = Medicine::latest()->take(10)->get();

        return view('Pharmacist.dashboard', compact('medicinesCount', 'ordersCount', 'medicines'));
    }

    // List all medicines
    public function medicineList()
    {
        $medicines = Medicine::all();
        return view('Pharmacist.medicine-list', compact('medicines'));
    }

    // Show medicine details
    public function medicineShow($id)
    {
        $medicine = Medicine::findOrFail($id);
        return view('Pharmacist.medicine-details', compact('medicine'));
    }

    // Create medicine form
    public function medicineCreate()
    {
        return view('Pharmacist.medicine-form');
    }

    // Store new medicine
    public function medicineStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        Medicine::create($request->all());

        return redirect()->route('pharmacist.dashboard')->with('success', 'Medicine added successfully');
    }

    // Edit medicine form
    public function medicineEdit($id)
    {
        $medicine = Medicine::findOrFail($id);
        return view('Pharmacist.medicine-form', compact('medicine'));
    }

    // Update medicine
    public function medicineUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $medicine = Medicine::findOrFail($id);
        $medicine->update($request->all());

        return redirect()->route('pharmacist.dashboard')->with('success', 'Medicine updated successfully');
    }

    // Delete medicine
    public function medicineDestroy($id)
    {
        $medicine = Medicine::findOrFail($id);
        $medicine->delete();

        return redirect()->route('pharmacist.dashboard')->with('success', 'Medicine deleted successfully');
    }
}
