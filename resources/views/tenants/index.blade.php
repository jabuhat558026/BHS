@extends('layouts.app')
@section('title','Tenants')
@section('page-title','Tenants Management')
@section('topbar-actions')
    <a href="{{ route('tenants.create') }}" class="btn btn-primary"><i class="fas fa-user-plus"></i> Add Tenant</a>
@endsection
@section('content')
<div class="filters-bar">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;width:100%;">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" name="search" class="form-control" placeholder="Search by name or contact..." value="{{ request('search') }}">
        </div>
        <select name="status" class="form-control" style="max-width:160px;">
            <option value="">All Status</option>
            @foreach(['Active','Inactive','Moved Out'] as $s)
                <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-ghost"><i class="fas fa-filter"></i> Filter</button>
        @if(request()->hasAny(['search','status'])) <a href="{{ route('tenants.index') }}" class="btn btn-outline">Clear</a> @endif
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Tenant</th><th>Contact</th><th>Room</th><th>Rate</th><th>Lease</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenants as $t)
                <tr>
                    <td class="fw-mono text-muted" style="font-size:11px;">{{ $t->TenantID }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#4f46e5);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;">
                                {{ strtoupper(substr($t->FirstName,0,1)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;">{{ $t->full_name }}</div>
                                <div class="text-muted" style="font-size:11px;">Added {{ $t->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="fw-mono" style="font-size:12px;">{{ $t->ContactNum }}</td>
                    <td>
                        <a href="{{ route('rooms.show',$t->RoomID) }}" class="text-accent" style="font-weight:600;">Room {{ $t->room->RoomNumber ?? '—' }}</a>
                        <div class="text-muted" style="font-size:11px;">{{ $t->room->RoomType ?? '' }}</div>
                    </td>
                    <td class="fw-mono text-green">₱{{ number_format($t->room->MonthlyRate ?? 0,0) }}</td>
                    <td>
                        @if($t->lease)
                            <span class="badge {{ $t->lease->Status==='Active'?'badge-green':($t->lease->Status==='Expired'?'badge-red':'badge-gray') }}">{{ $t->lease->Status }}</span>
                            <div class="text-muted" style="font-size:10px;margin-top:2px;">Ends {{ $t->lease->EndDate->format('M Y') }}</div>
                        @else
                            <span class="text-muted" style="font-size:12px;">No lease</span>
                        @endif
                    </td>
                    <td>
                        @if($t->Status==='Active') <span class="badge badge-green">Active</span>
                        @elseif($t->Status==='Inactive') <span class="badge badge-gray">Inactive</span>
                        @else <span class="badge badge-red">Moved Out</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;">
                            <a href="{{ route('tenants.show',$t->TenantID) }}" class="btn btn-ghost btn-sm btn-icon" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('tenants.edit',$t->TenantID) }}" class="btn btn-primary btn-sm btn-icon" title="Edit"><i class="fas fa-pen"></i></a>
                            <button onclick="confirmDelete('{{ route('tenants.destroy',$t->TenantID) }}')" class="btn btn-danger btn-sm btn-icon" title="Remove"><i class="fas fa-user-minus"></i></button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8">
                    <div class="empty-state"><i class="fas fa-users"></i><p>No tenants found.</p></div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tenants->hasPages())
    <div class="pagination">{{ $tenants->withQueryString()->links('pagination::default') }}</div>
    @endif
</div>
@endsection