@extends('layouts.app')
@section('title','Payments')
@section('page-title','Payment Records')
@section('topbar-actions')
    <a href="{{ route('payments.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Record Payment</a>
@endsection
@section('content')

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px;">
    <div class="stat-card green">
        <div class="stat-label">Total Collected</div>
        <div class="stat-value fw-mono" style="font-size:20px;">₱{{ number_format($totals['paid'],0) }}</div>
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Pending</div>
        <div class="stat-value fw-mono" style="font-size:20px;">₱{{ number_format($totals['pending'],0) }}</div>
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
    </div>
    <div class="stat-card red">
        <div class="stat-label">Overdue</div>
        <div class="stat-value fw-mono" style="font-size:20px;">₱{{ number_format($totals['overdue'],0) }}</div>
        <div class="stat-icon"><i class="fas fa-exclamation-circle"></i></div>
    </div>
</div>

<div class="filters-bar">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;width:100%;">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" name="search" class="form-control" placeholder="Search tenant..." value="{{ request('search') }}">
        </div>
        <select name="status" class="form-control" style="max-width:140px;">
            <option value="">All Status</option>
            @foreach(['Paid','Pending','Overdue'] as $s)
                <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>
            @endforeach
        </select>
        <select name="type" class="form-control" style="max-width:140px;">
            <option value="">All Types</option>
            @foreach(['Rent','Deposit','Utility','Other'] as $t)
                <option value="{{ $t }}" {{ request('type')===$t?'selected':'' }}>{{ $t }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-ghost"><i class="fas fa-filter"></i> Filter</button>
        @if(request()->hasAny(['search','status','type'])) <a href="{{ route('payments.index') }}" class="btn btn-outline">Clear</a> @endif
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>Tenant</th><th>Room</th><th>Amount</th><th>Type</th><th>Method</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td class="fw-mono text-muted" style="font-size:11px;">{{ $p->PaymentID }}</td>
                    <td style="font-weight:600;">{{ $p->tenant->full_name ?? '—' }}</td>
                    <td class="text-accent fw-mono">{{ $p->tenant->room->RoomNumber ?? '—' }}</td>
                    <td class="fw-mono" style="font-weight:700;color:var(--accent2);font-size:15px;">₱{{ number_format($p->Amount,2) }}</td>
                    <td><span class="badge badge-blue">{{ $p->PaymentType }}</span></td>
                    <td class="text-muted" style="font-size:12px;">{{ $p->PaymentMethod }}</td>
                    <td class="fw-mono text-muted" style="font-size:12px;">{{ $p->Date->format('M d, Y') }}</td>
                    <td>
                        @if($p->Status==='Paid') <span class="badge badge-green">✓ Paid</span>
                        @elseif($p->Status==='Pending') <span class="badge badge-amber">Pending</span>
                        @else <span class="badge badge-red">Overdue</span> @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;">
                            <a href="{{ route('payments.show',$p->PaymentID) }}" class="btn btn-ghost btn-sm btn-icon"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('payments.edit',$p->PaymentID) }}" class="btn btn-primary btn-sm btn-icon"><i class="fas fa-pen"></i></a>
                            <button onclick="confirmDelete('{{ route('payments.destroy',$p->PaymentID) }}')" class="btn btn-danger btn-sm btn-icon"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9"><div class="empty-state"><i class="fas fa-money-bill-wave"></i><p>No payments found.</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages()) <div class="pagination">{{ $payments->withQueryString()->links('pagination::default') }}</div> @endif
</div>
@endsection