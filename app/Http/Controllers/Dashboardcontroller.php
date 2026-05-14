<?php
namespace App\Http\Controllers;

use App\Models\{Room, Tenant, Payment, Utility, Expense, Lease, Owner};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms'     => Room::count(),
            'occupied_rooms'  => Room::where('Status','Occupied')->count(),
            'available_rooms' => Room::where('Status','Available')->count(),
            'total_tenants'   => Tenant::where('Status','Active')->count(),
            'monthly_revenue' => Payment::where('Status','Paid')
                                    ->whereMonth('Date', now()->month)
                                    ->whereYear('Date', now()->year)
                                    ->sum('Amount'),
            'pending_payments'=> Payment::where('Status','Pending')->count(),
            'total_expenses'  => Expense::whereMonth('ExpenseDate', now()->month)
                                    ->whereYear('ExpenseDate', now()->year)
                                    ->sum('Amount'),
            'active_leases'   => Lease::where('Status','Active')->count(),
        ];

        $recentPayments = Payment::with('tenant.room')
            ->orderByDesc('Date')->limit(5)->get();

        $recentExpenses = Expense::with(['owner','room'])
            ->orderByDesc('ExpenseDate')->limit(5)->get();

        $roomOccupancy = DB::table('view_room_occupancy')->get();

        $monthlyRevenue = DB::table('view_monthly_revenue')->limit(6)->get();

        $expiringSoon = Lease::where('Status','Active')
            ->whereBetween('EndDate', [now(), now()->addDays(30)])
            ->with('tenant.room')->get();

        return view('dashboard.index', compact(
            'stats','recentPayments','recentExpenses',
            'roomOccupancy','monthlyRevenue','expiringSoon'
        ));
    }
}