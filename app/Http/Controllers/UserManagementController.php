<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class UserManagementController extends Controller
{
    /**
     * Constructor applies middleware.
     */
    public function __construct()
    {
        // Apply authentication and role middleware
        // Only super-admin can access this controller
        $this->middleware(['auth', 'role:super-admin']);
    }

    /**
     * Display a list of users.
     */
    public function index()
    {
        // Load all users with their roles
        $users = User::with('role')->get();
        return view('users.index', compact('users'));
    }

    /**
     * Show the form to create a new user.
     */
    public function create()
    {
        // Load roles except super-admin
        $roles = Role::where('slug', '!=', 'super-admin')->get();
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created user in the database.
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role_id'  => 'required|exists:roles,id',
        ]);

        // Create the user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role_id'  => $request->role_id,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Show the form to edit an existing user.
     */
    public function edit($id)
    {
        $user  = User::findOrFail($id);
        $roles = Role::where('slug', '!=', 'super-admin')->get();
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update an existing user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role_id'  => 'required|exists:roles,id',
        ]);

        $user->name    = $request->name;
        $user->email   = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->role_id = $request->role_id;
        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Delete a user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent deleting super-admin
        if ($user->role && $user->role->slug === 'super-admin') {
            return redirect()->route('users.index')->with('error', 'Cannot delete super-admin.');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
