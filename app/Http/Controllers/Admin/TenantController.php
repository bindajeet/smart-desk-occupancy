<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller {
    public function index() {
        return Inertia::render('Admin/Tenants/Index', [
            'tenants' => Tenant::paginate(10),
        ]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:tenants',
            'plan_id' => 'required|exists:plans,id',
            // Other fields from document
        ]);

        $tenant = Tenant::create(array_merge($validated, [
            'id' => \Illuminate\Support\Str::uuid(),
            'status' => 'active',
        ]));

        return redirect()->route('admin.tenants.index')->with('success', 'Tenant created!');
    }

    // Update, delete similar
}