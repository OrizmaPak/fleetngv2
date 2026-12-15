<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class StaffPermissions
{
    public static function menuPermission($menu): ?string
    {
        $map = ['analytics'=>'dashboard.view', 'superadmin/analytics'=>'dashboard.view', 'client-list'=>'clients.view', 'superadmin/merchant-list'=>'merchants.view', 'superadmin/user-list'=>'users.view', 'driver-list'=>'drivers.view', 'location-list'=>'geofencing.view', 'trip-list'=>'trips.view', 'live-tracking'=>'tracking.view', 'map-history'=>'map_history.view', 'reports'=>'reports.view', 'expenses'=>'expenses.view', 'payment-list'=>'payments.view'];
        return $map[ltrim($menu->url ?? '', '/')] ?? null;
    }
    public static function forAction(string $controller, string $method, string $httpMethod): ?string
    {
        $areas = [
            'DashboardController' => 'dashboard', 'ClientController' => 'clients',
            'DriverController' => 'drivers', 'TripController' => 'trips',
            'LocationController' => 'geofencing', 'ReportController' => 'reports',
            'ExpenseController' => 'expenses', 'PaymentsController' => 'payments',
            'UserController' => 'users', 'MerchantController' => 'merchants',
            'PolicyPageController' => 'policies', 'SMSController' => 'trips',
        ];
        if (strpos($controller, 'TrackingController@') !== false) {
            return $method === 'map_history' ? 'map_history.view' : 'tracking.view';
        }
        if (strpos($method, 'payment_received') !== false || $method === 'trip_confirm_pos') return 'payments.confirm';
        if ($method === 'trip_invoice_pdf_download') return 'trips.view';
        foreach ($areas as $name => $area) {
            if (strpos($controller, '\\'.$name.'@') === false) continue;
            if ($name === 'PolicyPageController') return 'policies.'.($httpMethod === 'GET' ? 'view' : 'edit');
            if (strpos($method, 'get_') === 0) $action = 'view';
            elseif (preg_match('/delete|cancel/', $method)) $action = 'delete';
            elseif (preg_match('/^(add_|trip_add)|_add$/', $method)) $action = 'create';
            elseif (preg_match('/edit|update|status|change_|send_sms/', $method)) $action = 'edit';
            else $action = 'view';
            if ($httpMethod === 'GET' && in_array($action, ['create', 'edit'], true)) return $area.'.'.$action;
            return $area.'.'.$action;
        }
        return null;
    }
    public static function catalog(): array
    {
        return [
            'dashboard' => ['view'],
            'clients' => ['view', 'edit', 'delete'],
            'drivers' => ['view', 'create', 'edit', 'delete'],
            'trips' => ['view', 'create', 'edit', 'delete'],
            'payments' => ['view', 'confirm'],
            'geofencing' => ['view', 'create', 'edit', 'delete'],
            'tracking' => ['view'],
            'map_history' => ['view'],
            'reports' => ['view'],
            'expenses' => ['view', 'edit', 'delete'],
            'users' => ['view', 'create', 'edit', 'delete'],
            'merchants' => ['view', 'create', 'edit', 'delete'],
            'policies' => ['view', 'edit'],
        ];
    }

    public static function keys(): array
    {
        $keys = [];
        foreach (self::catalog() as $area => $actions) {
            foreach ($actions as $action) $keys[] = $area . '.' . $action;
        }
        return $keys;
    }

    /** Existing unassigned users continue to use the existing role restrictions. */
    public static function allows(User $user, string $permission): bool
    {
        if (!in_array($permission, self::keys(), true)) return false;
        if ((int) $user->user_type === 1) return true;
        $assignment = DB::table('staff_access_assignments')->where('user_id', $user->id)->first();
        if (!$assignment) return true;
        $override = DB::table('staff_permission_overrides')->where('user_id', $user->id)
            ->where('permission', $permission)->first();
        if ($override) return (bool) $override->allowed;
        if (!$assignment->role_id) return false;
        return DB::table('staff_role_permissions')->join('staff_roles', 'staff_roles.id', '=', 'staff_role_permissions.role_id')
            ->where('staff_roles.id', $assignment->role_id)->where('staff_roles.active', true)
            ->where('staff_role_permissions.permission', $permission)->exists();
    }
}
