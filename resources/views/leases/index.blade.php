@extends('layouts.app')
@section('title','Leases')
@section('page-title','Lease Agreements')
@section('topbar-actions')
    <a href="{{ route('leases.create') }}" class="btn btn-primary"><i class="fas fa-file-circle-plus"></i> New Lease</a>
@endsection
@section('content')
<div class="filters-bar">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" name="search" class="form-control" placeholder="Search tenant..." value="{{ request('search') }}">
        </div>
        <select name="status" class="form-control" style="max-width:160px;">
            <option value="">All Status</option>
            @foreach(['Active','Expired','Terminated'] as $s)
                <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-ghost"><i class="fas fa-filter"></i> Filter</button>
        @if(request()->hasAny(['search','status'])) <a href="{{ route('leases.index') }}" class="btn btn-outline">Clear</a> @endif
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Lease ID</th><th>Tenant</th><th>Room</th><th>Period</th><th>Deposit</th><th>Status</th><th>Expires In</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($leases as $l)
                <tr>
                    <td class="fw-mono text-muted" style="font-size:11px;">#{{ $l->LeaseID }}</td>
                    <td>
                        <div style="font-weight:600;">{{ $l->tenant->full_name ?? '—' }}</div>
                        <div class="text-muted" style="font-size:11px;">{{ $l->tenant->ContactNum ?? '' }}</div>
                    </td>
                    <td><span class="text-accent fw-mono">{{ $l->tenant->room->RoomNumber ?? '—' }}</span></td>
                    <td class="fw-mono" style="font-size:11px;">{{ $l->StartDate->format('M d,Y') }} → {{ $l->EndDate->format('M d,Y') }}</td>
                    <td class="fw-mono text-amber">₱{{ number_format($l->SecurityDeposit,0) }}</td>
                    <td>
                        @if($l->Status==='Active') <span class="badge badge-green">Active</span>
                        @elseif($l->Status==='Expired') <span class="badge badge-red">Expired</span>
                        @else <span class="badge badge-gray">Terminated</span> @endif
                    </td>
                    <td>
                        @if($l->Status==='Active')
                            @php $days = now()->diffInDays($l->EndDate, false); @endphp
                            @if($days < 0) <span class="text-red" style="font-size:12px;">Expired {{ abs($days) }}d ago</span>
                            @elseif($days <= 30) <span class="text-muted" style="font-size:12px;color:#f97316!important;">{{ $days }}d left</span>
                            @else <span class="text-muted" style="font-size:12px;">{{ $days }}d</span>
                            @endif
                        @else <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;">
                            <a href="{{ route('leases.show',$l->LeaseID) }}" class="btn btn-ghost btn-sm btn-icon"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('leases.edit',$l->LeaseID) }}" class="btn btn-primary btn-sm btn-icon"><i class="fas fa-pen"></i></a>
                            <button onclick="confirmDelete('{{ route('leases.destroy',$l->LeaseID) }}')" class="btn btn-danger btn-sm btn-icon"><i class="fas fa-ban"></i></button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8"><div class="empty-state"><i class="fas fa-file-contract"></i><p>No leases found.</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($leases->hasPages()) <div class="pagination">{{ $leases->withQueryString()->links('pagination::default') }}</div> @endif
</div>
@endsection