<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Department;

class AdminController extends Controller
{
    // Dashboard
    // public function dashboard()
    // {
    //     $patientsCount = \App\Models\Patient::count();
    //     $doctorsCount = \App\Models\Doctor::count();
    //     return view('admin.dashboard', compact('patientsCount', 'doctorsCount'));
    // }
public function dashboard()
    {
        return view('admin.dashboard');
    }
    // Users
    public function users()
    {
        $users = User::all();
        return view('admin.user', compact('users'));
    }

    // Departments
    public function departments()
    {
        $departments = Department::all();
        return view('admin.departments', compact('departments'));
    }

    // Add User
    public function addUser(Request $request)
    {
        $validated = $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6'
        ]);
        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);
        return redirect()->back()->with('success','User Added Successfully');
    }

    // Add Department
    public function addDepartment(Request $request)
    {
        $request->validate(['name'=>'required']);
        Department::create($request->all());
        return redirect()->back()->with('success','Department Added Successfully');
    }
}
