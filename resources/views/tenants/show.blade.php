@extends('layouts.app')
@section('title','Tenant: '.$tenant->full_name)
@section('page-title','<span>{{ $tenant->full_name }}</span>')
@section('topbar-actions')
    <a href="{{ route('tenants.edit', $tenant->TenantID) }}" class="btn btn-primary"><i class="fas fa-pen"></i> Edit</a>
    <a href="{{ route('tenants.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div class="grid-2">
    <div>
        <div class="card mb-2">
            <div class="card-header">
                <span class="card-title">Tenant Profile</span>
                @if($tenant->Status==='Active') <span class="badge badge-green">Active</span>
                @elseif($tenant->Status==='Inactive') <span class="badge badge-gray">Inactive</span>
                @else <span class="badge badge-red">Moved Out</span> @endif
            </div>
            <div class="card-body">
                <div style="text-align:center;margin-bottom:20px;">
                    <div style="width:70px;height:70px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#4f46e5);display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;margin:0 auto 10px;">
                        {{ strtoupper(substr($tenant->FirstName,0,1)) }}
                    </div>
                    <div style="font-size:18px;font-weight:700;">{{ $tenant->full_name }}</div>
                    <div class="text-muted" style="font-size:13px;">{{ $tenant->ContactNum }}</div>
                </div>
                <table style="width:100%;">
                    <tr><td class="text-muted" style="padding:6px 0;font-size:12px;width:40%;">Room</td><td class="text-accent fw-mono" style="font-weight:700;">{{ $tenant->room->RoomNumber ?? '—' }}</td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;font-size:12px;">Type</td><td>{{ $tenant->room->RoomType ?? '—' }}</td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;font-size:12px;">Monthly Rate</td><td class="fw-mono text-green">₱{{ number_format($tenant->room->MonthlyRate ?? 0,2) }}</td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;font-size:12px;">Owner</td><td>{{ $tenant->room->owner->full_name ?? '—' }}</td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;font-size:12px;">Member Since</td><td class="fw-mono" style="font-size:12px;">{{ $tenant->created_at->format('M d, Y') }}</td></tr>
                </table>
            </div>
        </div>

        @if($tenant->lease)
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-file-contract" style="color:var(--accent3);margin-right:6px;"></i>Lease Agreement</span>
                <a href="{{ route('leases.show', $tenant->lease->LeaseID) }}" class="btn btn-ghost btn-sm">View</a>
            </div>
            <div class="card-body">
                <table style="width:100%;">
                    <tr><td class="text-muted" style="font-size:12px;padding:5px 0;">Status</td><td><span class="badge {{ $tenant->lease->Status==='Active'?'badge-green':($tenant->lease->Status==='Expired'?'badge-red':'badge-gray') }}">{{ $tenant->lease->Status }}</span></td></tr>
                    <tr><td class="text-muted" style="font-size:12px;padding:5px 0;">Start</td><td class="fw-mono">{{ $tenant->lease->StartDate->format('M d, Y') }}</td></tr>
                    <tr><td class="text-muted" style="font-size:12px;padding:5px 0;">End</td><td class="fw-mono">{{ $tenant->lease->EndDate->format('M d, Y') }}</td></tr>
                    <tr><td class="text-muted" style="font-size:12px;padding:5px 0;">Deposit</td><td class="fw-mono text-accent">₱{{ number_format($tenant->lease->SecurityDeposit,2) }}</td></tr>
                </table>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body" style="text-align:center;padding:30px;">
                <div style="color:var(--muted);margin-bottom:12px;"><i class="fas fa-file-contract" style="font-size:28px;"></i></div>
                <p class="text-muted" style="margin-bottom:12px;">No lease agreement</p>
                <a href="{{ route('leases.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Create Lease</a>
            </div>
        </div>
        @endif
    </div>

    <div>
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-money-bill" style="color:var(--accent2);margin-right:6px;"></i>Payment History</span>
                <a href="{{ route('payments.create') }}" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Record</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Date</th><th>Amount</th><th>Type</th><th>Method</th><th>Status</th></tr></thead>
                    <tbody>
                        @php $totalPaid = 0; @endphp
                        @forelse($tenant->payments as $p)
                        @php if($p->Status==='Paid') $totalPaid += $p->Amount; @endphp
                        <tr>
                            <td class="fw-mono" style="font-size:11px;">{{ $p->Date->format('M d, Y') }}</td>
                            <td class="fw-mono text-green">₱{{ number_format($p->Amount,2) }}</td>
                            <td><span class="badge badge-blue" style="font-size:10px;">{{ $p->PaymentType }}</span></td>
                            <td class="text-muted" style="font-size:11px;">{{ $p->PaymentMethod }}</td>
                            <td>
                                @if($p->Status==='Paid') <span class="badge badge-green">Paid</span>
                                @elseif($p->Status==='Pending') <span class="badge badge-amber">Pending</span>
                                @else <span class="badge badge-red">Overdue</span> @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-muted" style="text-align:center;padding:24px;">No payments recorded</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($tenant->payments->count() > 0)
            <div style="padding:14px 16px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
                <span class="text-muted" style="font-size:12px;">Total Paid</span>
                <span class="fw-mono text-accent" style="font-weight:700;font-size:16px;">₱{{ number_format($totalPaid,2) }}</span>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection