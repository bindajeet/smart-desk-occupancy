<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Stancl\Tenancy\Database\Models\Tenant;
use Illuminate\Support\Facades\Auth;

class TenantMiddleware {
    
    public function handle(Request $request, Closure $next) {
        $tenantId = $request->route('tenant') ?? session('tenant_id');  // From URL or session

        if (!$tenantId && Auth::check()) {
            $tenantId = Auth::user()->tenant_id;
        }

        if ($tenantId) {
            $tenant = Tenant::find($tenantId);
            if ($tenant && $tenant->status === 'active') {
                tenancy()->initialize($tenant);  // stancl call
                session(['tenant_id' => $tenant->id]);
                return $next($request);
            }
        }

        // Redirect to select tenant or 404
        return redirect('/tenants/select')->with('error', 'Invalid tenant access.');
    }
}