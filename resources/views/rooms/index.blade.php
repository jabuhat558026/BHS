@extends('layouts.app')
@section('title','Rooms')
@section('page-title','Rooms Management')
@section('topbar-actions')
    <a href="{{ route('rooms.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Room</a>
@endsection

@section('content')
<div class="filters-bar">
    <form method="GET" action="{{ route('rooms.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;width:100%;">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" name="search" class="form-control" placeholder="Search room number..." value="{{ request('search') }}">
        </div>
        <select name="status" class="form-control" style="max-width:160px;">
            <option value="">All Status</option>
            <option value="Available" {{ request('status')==='Available'?'selected':'' }}>Available</option>
            <option value="Occupied"  {{ request('status')==='Occupied'?'selected':'' }}>Occupied</option>
            <option value="Maintenance" {{ request('status')==='Maintenance'?'selected':'' }}>Maintenance</option>
        </select>
        <select name="type" class="form-control" style="max-width:140px;">
            <option value="">All Types</option>
            @foreach(['Single','Double','Studio','Suite'] as $t)
                <option value="{{ $t }}" {{ request('type')===$t?'selected':'' }}>{{ $t }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-ghost"><i class="fas fa-filter"></i> Filter</button>
        @if(request()->hasAny(['search','status','type']))
            <a href="{{ route('rooms.index') }}" class="btn btn-outline">Clear</a>
        @endif
        <div style="margin-left:auto;">
            <span class="text-muted fw-mono" style="font-size:12px;">{{ $rooms->total() }} rooms total</span>
        </div>
    </form>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px;">
    @forelse($rooms as $room)
    <div class="card" style="transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 30px rgba(0,0,0,.3)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
        <div style="padding:20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:start;">
            <div>
                <div style="font-size:22px;font-weight:800;font-family:'DM Mono',monospace;color:var(--accent);">{{ $room->RoomNumber }}</div>
                <div class="text-muted" style="font-size:12px;">{{ $room->RoomType }}</div>
            </div>
            @if($room->Status === 'Occupied')
                <span class="badge badge-green">● Occupied</span>
            @elseif($room->Status === 'Available')
                <span class="badge badge-amber">○ Available</span>
            @else
                <span class="badge badge-red">⚠ Maintenance</span>
            @endif
        </div>
        <div style="padding:16px 20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <span class="text-muted" style="font-size:12px;">Monthly Rate</span>
                <span class="fw-mono" style="font-size:18px;font-weight:700;color:var(--accent2);">₱{{ number_format($room->MonthlyRate,0) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                <span class="text-muted" style="font-size:12px;">Owner</span>
                <span style="font-size:12.5px;">{{ $room->owner->full_name ?? '—' }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;margin-bottom:16px;">
                <span class="text-muted" style="font-size:12px;">Tenants</span>
                <span style="font-size:12.5px;color:{{ $room->active_tenants_count > 0 ? 'var(--accent2)' : 'var(--muted)' }};">
                    {{ $room->activeTenants->count() }} active
                </span>
            </div>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('rooms.show', $room->RoomID) }}" class="btn btn-ghost btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-eye"></i> View</a>
                <a href="{{ route('rooms.edit', $room->RoomID) }}" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-pen"></i> Edit</a>
                <button onclick="confirmDelete('{{ route('rooms.destroy', $room->RoomID) }}')" class="btn btn-danger btn-sm btn-icon"><i class="fas fa-trash"></i></button>
            </div>
        </div>
    </div>
    @empty
    <div class="empty-state" style="grid-column:1/-1;">
        <i class="fas fa-door-open"></i>
        <p>No rooms found. <a href="{{ route('rooms.create') }}" class="text-accent">Add your first room</a></p>
    </div>
    @endforelse
</div>

@if($rooms->hasPages())
<div class="pagination mt-2">
    {{ $rooms->links('pagination::default') }}
</div>
@endif
@endsection