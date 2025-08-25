<?php
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\{
    LoginController,
    RegisterController,
    ForgotPasswordController,
    ResetPasswordController
};
//this profile controller
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\ContactController;

use App\Http\Controllers\{
    AdminController,
    ReceptionistController,
    DoctorController,
    NurseController,
    PharmacistController,
    LabTechnicianController,
    FinanceController,
    PatientController,
    AppointmentController,
    MedicalRecordController,
    PrescriptionController,
    InvoiceController,
    DepartmentController,
    RoomController,
    HomeController,
    RolesController,
    PermissionsController
};

/*
|--------------------------------------------------------------------------
| Guest Pages
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Dashboard & Authenticated Routes
|--------------------------------------------------------------------------
*/
// Route::middleware(['auth'])->group(function () {

//     // Generic dashboard redirect based on role
//     Route::get('/dashboard', function () {
//         $user = Auth::user();

//         return match($user->role) {
//             'admin' => redirect()->route('admin.dashboard'),
//             'receptionist' => redirect()->route('receptionist.dashboard'),
//             'doctor' => redirect()->route('doctor.dashboard'),
//             'nurse' => redirect()->route('nurse.dashboard'),
//             'pharmacist' => redirect()->route('pharmacist.dashboard'),
//             'lab_technician' => redirect()->route('lab-technician.dashboard'),
//             'finance_accountant' => redirect()->route('finance-accountant.dashboard'),
//             default => redirect('/home'),
//         };
//     })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Role-Specific Dashboards with role middleware
    |--------------------------------------------------------------------------
    // */
    // Route::middleware('role:admin')->group(function () {
    //     Route::get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
    //     Route::resource('roles', RolesController::class);
    //     Route::resource('permissions', PermissionsController::class);
    // });

    Route::middleware('role:receptionist')->group(function () {
        Route::get('/receptionist/dashboard', fn() => view('receptionist.dashboard'))->name('receptionist.dashboard');
    });

    Route::middleware('role:doctor')->group(function () {
        Route::get('/doctor/dashboard', fn() => view('doctor.dashboard'))->name('doctor.dashboard');
    });

    Route::middleware('role:nurse')->group(function () {
        Route::get('/nurse/dashboard', fn() => view('nurse.dashboard'))->name('nurse.dashboard');
    });

    Route::middleware('role:pharmacist')->group(function () {
        Route::get('/pharmacist/dashboard', fn() => view('pharmacist.dashboard'))->name('pharmacist.dashboard');
    });

    Route::middleware('role:lab-technician')->group(function () {
        Route::get('/lab/dashboard', fn() => view('lab.dashboard'))->name('lab.dashboard');
    });

    Route::middleware('role:finance')->group(function () {
        Route::get('/finance/dashboard', fn() => view('finance.dashboard'))->name('finance.dashboard');
    });

    /*
    |--------------------------------------------------------------------------
    | Resource Routes for HMS Actors
    |--------------------------------------------------------------------------
    */
    Route::resources([
        'admins' => AdminController::class,
        'receptionists' => ReceptionistController::class,
        'doctors' => DoctorController::class,
        'nurses' => NurseController::class,
        'pharmacists' => PharmacistController::class,
        'labtechnicians' => LabTechnicianController::class,
        'finances' => FinanceController::class,
        'patients' => PatientController::class,
    ]);

    /*
    |--------------------------------------------------------------------------
    | Resource Routes for Hospital Entities
    |--------------------------------------------------------------------------
    */
    Route::resources([
        'appointments' => AppointmentController::class,
        'medicalrecords' => MedicalRecordController::class,
        'prescriptions' => PrescriptionController::class,
        'invoices' => InvoiceController::class,
        'departments' => DepartmentController::class,
        'rooms' => RoomController::class,
    ]);
    Route::middleware(['auth','role:super-admin'])->group(function() {
    Route::resource('users', UserManagementController::class);
});

//profile dashboard bases on their role


Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/show/', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/delete', [ProfileController::class, 'destroy'])->name('profile.delete');
});
