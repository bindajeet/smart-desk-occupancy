<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Http\Kernel as HttpKernel;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Models\Tenant;
use Inertia\Inertia;  // <-- YE ADD KARO: Inertia import for render

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes (no tenant needed)
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Auth routes (Breeze scaffold – login/register/verify etc.)
require __DIR__.'/auth.php';

// Super Admin Routes (No tenant middleware – global access)
Route::middleware(['auth', 'verified'])->group(function () {
    // Only super_admin can access
    Route::get('/admin/dashboard', function () {
        if (Auth::user()->role !== 'super_admin') {
            abort(403, 'Access denied.');
        }
        return Inertia::render('Admin/Dashboard', [
            'tenants' => Tenant::withCount(['employees', 'desks'])->get(),
            'plans' => \App\Models\Plan::all(),
        ]);
    })->name('admin.dashboard');

    Route::get('/admin/tenants', function () {
        if (Auth::user()->role !== 'super_admin') {
            abort(403);
        }
        return Inertia::render('Admin/Tenants/Index', [
            'tenants' => Tenant::with('subscription.plan')->paginate(10),
        ]);
    })->name('admin.tenants.index');

    Route::get('/admin/tenants/create', function () {
        if (Auth::user()->role !== 'super_admin') {
            abort(403);
        }
        return Inertia::render('Admin/Tenants/Create', [
            'plans' => \App\Models\Plan::all(),
        ]);
    })->name('admin.tenants.create');

    // Profile (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Tenant-Specific Routes (Apply tenant middleware – office_owner/manager/employee)
Route::middleware(['auth', 'verified', 'tenant'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $tenant = tenancy()->tenant;  // From stancl/tenancy

        if ($user->role === 'super_admin') {
            return redirect('/admin/dashboard');
        }

        // Employee/Owner dashboard
        return Inertia::render('Tenant/Dashboard', [
            'user' => $user,
            'tenant' => $tenant,
            'desks' => \App\Models\Desk::where('tenant_id', $tenant->id)
                ->with(['device', 'defaultOwner', 'statusLogs' => function($query) {
                    $query->latest()->limit(1);
                }])
                ->get(),
            'freeSeats' => \App\Models\Desk::where('tenant_id', $tenant->id)->whereDoesntHave('statusLogs', function($q) {
                $q->where('status', 1)->where('recorded_at', '>', now()->subMinutes(5));
            })->count(),
            'analytics' => [  // Quick stats
                'peakHours' => \App\Models\DeskOccupancyInterval::where('tenant_id', $tenant->id)
                    ->selectRaw('HOUR(start_at) as hour, COUNT(*) as count')
                    ->groupBy('hour')
                    ->orderBy('count', 'desc')
                    ->limit(5)
                    ->get(),
            ],
        ]);
    })->name('dashboard');

    // Desks & Booking Routes
    Route::get('/desks', function () {
        $tenant = tenancy()->tenant;
        return Inertia::render('Tenant/Desks/Index', [
            'desks' => \App\Models\Desk::where('tenant_id', $tenant->id)
                ->with('device')
                ->get(),
        ]);
    })->name('desks.index');

    Route::post('/bookings', function (Request $request) {
        $user = Auth::user();
        if (!Gate::allows('book-seat', $user->tenant)) {
            abort(403);
        }
        // Create booking logic
        $booking = \App\Models\Booking::create([
            'tenant_id' => $user->tenant_id,
            'resource_type' => 'desk',
            'resource_id' => $request->desk_id,
            'employee_id' => $user->employee->id,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
            'status' => 'confirmed',
        ]);
        return back()->with('success', 'Seat booked!');
    })->name('bookings.store');

    // Reports
    Route::get('/reports/attendance', function (Request $request) {
        $user = Auth::user();
        if (!Gate::allows('view-reports', $user->tenant)) {
            abort(403);
        }
        $month = $request->month ?? now()->format('Y-m');
        $records = \App\Models\AttendanceRecord::where('tenant_id', $user->tenant_id)
            ->whereYear('date', explode('-', $month)[0])
            ->whereMonth('date', explode('-', $month)[1])
            ->with('employee')
            ->get();
        return Inertia::render('Tenant/Reports/Attendance', [
            'records' => $records,
            'month' => $month,
        ]);
    })->name('reports.attendance');

    // Logout with tenancy end
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        tenancy()->end();  // stancl/tenancy cleanup
        return redirect('/');
    })->name('logout');
});

// API Routes for Devices (No auth for pings, but signed – separate in api.php later)
Route::prefix('api/v1')->group(function () {
    // Device ping endpoint (next part mein detail)
    Route::post('/devices/{id}/ping', [\App\Http\Controllers\DeviceController::class, 'ping']);
});