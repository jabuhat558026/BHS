@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard Overview')
@section('topbar-actions')
    <span class="text-muted fw-mono" style="font-size:12px;">{{ now()->format('l, F j Y') }}</span>
@endsection

@section('content')
<div class="stats-grid">
    <div class="stat-card amber">
        <div class="stat-label">Total Rooms</div>
        <div class="stat-value">{{ $stats['total_rooms'] }}</div>
        <div class="stat-icon"><i class="fas fa-door-open"></i></div>
        <a href="{{ route('rooms.index') }}" class="text-muted" style="font-size:12px;">View all →</a>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Active Tenants</div>
        <div class="stat-value">{{ $stats['total_tenants'] }}</div>
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <a href="{{ route('tenants.index') }}" class="text-muted" style="font-size:12px;">View all →</a>
    </div>
    <div class="stat-card purple">
        <div class="stat-label">Revenue This Month</div>
        <div class="stat-value fw-mono" style="font-size:20px;">₱{{ number_format($stats['monthly_revenue'],0) }}</div>
        <div class="stat-icon"><i class="fas fa-peso-sign"></i></div>
        <a href="{{ route('payments.index') }}" class="text-muted" style="font-size:12px;">View payments →</a>
    </div>
    <div class="stat-card {{ $stats['pending_payments'] > 0 ? 'red' : 'green' }}">
        <div class="stat-label">Pending Payments</div>
        <div class="stat-value">{{ $stats['pending_payments'] }}</div>
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
        <a href="{{ route('payments.index') }}?status=Pending" class="text-muted" style="font-size:12px;">Resolve →</a>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Occupied Rooms</div>
        <div class="stat-value">{{ $stats['occupied_rooms'] }}</div>
        <div class="stat-icon"><i class="fas fa-bed"></i></div>
        <small class="text-muted">{{ $stats['available_rooms'] }} available</small>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Active Leases</div>
        <div class="stat-value">{{ $stats['active_leases'] }}</div>
        <div class="stat-icon"><i class="fas fa-file-contract"></i></div>
        <a href="{{ route('leases.index') }}" class="text-muted" style="font-size:12px;">View all →</a>
    </div>
    <div class="stat-card red">
        <div class="stat-label">Expenses This Month</div>
        <div class="stat-value fw-mono" style="font-size:20px;">₱{{ number_format($stats['total_expenses'],0) }}</div>
        <div class="stat-icon"><i class="fas fa-receipt"></i></div>
        <a href="{{ route('expenses.index') }}" class="text-muted" style="font-size:12px;">View all →</a>
    </div>
    <div class="stat-card {{ $expiringSoon->count() > 0 ? 'orange' : 'green' }}">
        <div class="stat-label">Leases Expiring Soon</div>
        <div class="stat-value">{{ $expiringSoon->count() }}</div>
        <div class="stat-icon"><i class="fas fa-calendar-xmark"></i></div>
        <small class="text-muted">Within 30 days</small>
    </div>
</div>

{{-- Expiring Leases Warning --}}
@if($expiringSoon->count() > 0)
<div class="alert alert-warn" style="margin-bottom:20px;">
    <i class="fas fa-triangle-exclamation"></i>
    <div>
        <strong>{{ $expiringSoon->count() }} lease(s) expiring within 30 days!</strong>
        {{ $expiringSoon->pluck('tenant.full_name')->join(', ') }}
    </div>
</div>
@endif

<div class="grid-2">
    {{-- Room Occupancy Table --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-door-open" style="color:var(--accent);margin-right:8px;"></i>Room Occupancy</span>
            <a href="{{ route('rooms.index') }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Room</th><th>Type</th><th>Tenants</th><th>Status</th><th>Rate</th></tr>
                </thead>
                <tbody>
                    @forelse($roomOccupancy as $room)
                    <tr>
                        <td><strong>{{ $room->RoomNumber }}</strong></td>
                        <td><span class="text-muted">{{ $room->RoomType }}</span></td>
                        <td>{{ $room->TenantCount }}</td>
                        <td>
                            @if($room->Status === 'Occupied')
                                <span class="badge badge-green">Occupied</span>
                            @elseif($room->Status === 'Available')
                                <span class="badge badge-amber">Available</span>
                            @else
                                <span class="badge badge-red">{{ $room->Status }}</span>
                            @endif
                        </td>
                        <td class="fw-mono text-accent">₱{{ number_format($room->MonthlyRate,0) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-muted" style="text-align:center;padding:20px;">No rooms found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Payments --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-money-bill-wave" style="color:var(--accent2);margin-right:8px;"></i>Recent Payments</span>
            <a href="{{ route('payments.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Tenant</th><th>Amount</th><th>Type</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @forelse($recentPayments as $p)
                    <tr>
                        <td>
                            <div style="font-weight:600;">{{ $p->tenant->full_name ?? '—' }}</div>
                            <div class="text-muted" style="font-size:11px;">Room {{ $p->tenant->room->RoomNumber ?? '—' }}</div>
                        </td>
                        <td class="fw-mono text-green">₱{{ number_format($p->Amount,0) }}</td>
                        <td><span class="badge badge-blue">{{ $p->PaymentType }}</span></td>
                        <td>
                            @if($p->Status==='Paid')   <span class="badge badge-green">Paid</span>
                            @elseif($p->Status==='Pending') <span class="badge badge-amber">Pending</span>
                            @else <span class="badge badge-red">Overdue</span>
                            @endif
                        </td>
                        <td class="text-muted fw-mono" style="font-size:12px;">{{ $p->Date->format('M d') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-muted" style="text-align:center;padding:20px;">No payments yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="grid-2 mt-2">
    {{-- Monthly Revenue --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-chart-bar" style="color:var(--accent3);margin-right:8px;"></i>Monthly Revenue Summary</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Month</th><th>Rent</th><th>Deposit</th><th>Utility</th><th>Total</th></tr>
                </thead>
                <tbody>
                    @forelse($monthlyRevenue as $m)
                    <tr>
                        <td class="fw-mono">{{ $m->Month }}</td>
                        <td class="fw-mono">₱{{ number_format($m->RentRevenue,0) }}</td>
                        <td class="fw-mono">₱{{ number_format($m->DepositRevenue,0) }}</td>
                        <td class="fw-mono">₱{{ number_format($m->UtilityRevenue,0) }}</td>
                        <td class="fw-mono text-accent" style="font-weight:700;">₱{{ number_format($m->TotalRevenue,0) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-muted" style="text-align:center;padding:20px;">No data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Expenses --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-receipt" style="color:var(--danger);margin-right:8px;"></i>Recent Expenses</span>
            <a href="{{ route('expenses.create') }}" class="btn btn-ghost btn-sm"><i class="fas fa-plus"></i> Add</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Description</th><th>Category</th><th>Amount</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @forelse($recentExpenses as $e)
                    <tr>
                        <td style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $e->Description }}</td>
                        <td>
                            <span class="badge {{ $e->Category==='Repairs'?'badge-red':($e->Category==='Maintenance'?'badge-amber':'badge-gray') }}">
                                {{ $e->Category }}
                            </span>
                        </td>
                        <td class="fw-mono text-red">₱{{ number_format($e->Amount,0) }}</td>
                        <td class="text-muted fw-mono" style="font-size:12px;">{{ $e->ExpenseDate->format('M d') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-muted" style="text-align:center;padding:20px;">No expenses</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection