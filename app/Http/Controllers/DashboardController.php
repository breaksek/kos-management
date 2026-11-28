<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'owner') {
            return $this->ownerDashboard();
        }

        return $this->tenantDashboard();
    }

    private function ownerDashboard()
    {
        $totalRooms = Room::count();

        $availableRooms = Room::where('status', 'available')->count();

        $occupiedRooms = Room::where('status', 'occupied')->count();

        $maintenanceRooms = Room::where('status', 'maintenance')->count();

        $totalTenants = Tenant::where('status', 'active')->count();

        $totalRoomTypes = RoomType::count();

        $totalPayments = Payment::count();

        $totalRevenue = Payment::where('status', 'paid')
            ->sum('amount');

        $recentPayments = Payment::with(['tenant.user', 'room'])
            ->latest()
            ->take(5)
            ->get();

        $recentTenants = Tenant::with(['user', 'room'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.owner', compact(
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'maintenanceRooms',
            'totalTenants',
            'totalRoomTypes',
            'totalPayments',
            'totalRevenue',
            'recentPayments',
            'recentTenants'
        ));
    }

    private function tenantDashboard()
    {
        $user = auth()->user();

        $tenant = Tenant::with(['room.roomType', 'payments'])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        $totalPayments = $tenant
            ? $tenant->payments()->count()
            : 0;

        $paidPayments = $tenant
            ? $tenant->payments()->where('status', 'paid')->count()
            : 0;

        $recentPayments = $tenant
            ? $tenant->payments()->latest()->take(5)->get()
            : collect();

        return view('dashboard.tenant', compact(
            'tenant',
            'totalPayments',
            'paidPayments',
            'recentPayments'
        ));
    }
}
