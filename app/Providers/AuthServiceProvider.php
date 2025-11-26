<?php
// ... existing
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider {
    // ... existing boot()

    public function boot(): void {
        // Existing...

        // Example Gates (document ke perms: CRUD tenants, users, etc.)
        Gate::define('manage-tenants', function (User $user) {
            return $user->hasPermission('crud:tenants');
        });

        Gate::define('manage-users', function (User $user, $tenant = null) {
            return $user->hasPermission('crud:users', $tenant);
        });

        Gate::define('view-reports', function (User $user, $tenant = null) {
            return in_array($user->role, ['office_owner', 'office_manager']) && $user->hasPermission('read:reports', $tenant);
        });

        Gate::define('book-seat', function (User $user, $tenant = null) {
            return $user->role === 'employee' && $user->hasPermission('create:bookings', $tenant);
        });

        // More: manage-devices, generate-invoices, etc. – Document ke hisab add karo
    }
}