@extends('layouts.app')
@section('title','Utilities')
@section('page-title','Utility Monitoring')
@section('topbar-actions')
    <a href="{{ route('utilities.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Record Reading</a>
@endsection
@section('content')

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px;">
    <div class="stat-card amber">
        <div class="stat-label">Total Readings</div>
        <div class="stat-value">{{ DB::table('utilities')->count() }}</div>
        <div class="stat-icon"><i class="fas fa-bolt"></i></div>
    </div>
    <div class="stat-card blue">
        <div class="stat-label">Monitored Rooms</div>
        <div class="stat-value">{{ DB::table('utilities')->distinct('RoomID')->count('RoomID') }}</div>
        <div class="stat-icon"><i class="fas fa-door-open"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Latest Reading</div>
        @php $latest = DB::table('utilities')->orderByDesc('Date')->first(); @endphp
        <div style="font-size:13px;font-weight:600;margin-top:6px;">
            @if($latest)
                {{ $latest->UtilityType }}<br>
                <span class="text-muted" style="font-size:11px;">{{ Carbon\Carbon::parse($latest->Date)->format('M d, Y') }}</span>
            @else
                <span class="text-muted">No readings yet</span>
            @endif
        </div>
        <div class="stat-icon"><i class="fas fa-calendar-days"></i></div>
    </div>
</div>

<div class="filters-bar">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;width:100%;">
        <select name="type" class="form-control" style="max-width:160px;">
            <option value="">All Types</option>
            @foreach(['Electricity','Water','Internet'] as $t)
                <option value="{{ $t }}" {{ request('type')===$t?'selected':'' }}>{{ $t }}</option>
            @endforeach
        </select>
        <select name="room" class="form-control" style="max-width:160px;">
            <option value="">All Rooms</option>
            @foreach($rooms as $room)
                <option value="{{ $room->RoomID }}" {{ request('room')==$room->RoomID?'selected':'' }}>Room {{ $room->RoomNumber }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-ghost"><i class="fas fa-filter"></i> Filter</button>
        @if(request()->hasAny(['type','room'])) <a href="{{ route('utilities.index') }}" class="btn btn-outline">Clear</a> @endif
    </form>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-receipt" style="color:var(--accent);margin-right:8px;"></i>Readings</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Room</th><th>Type</th><th>Period</th><th>Consumption</th><th>Rate</th><th>Amount</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($utilities as $u)
                    <tr>
                        <td class="text-accent fw-mono" style="font-weight:700;">{{ $u->room->RoomNumber ?? '—' }}</td>
                        <td>
                            @php
                                $badgeClass = $u->UtilityType === 'Electricity' ? 'badge-amber' : ($u->UtilityType === 'Water' ? 'badge-blue' : 'badge-purple');
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $u->UtilityType }}</span>
                        </td>
                        <td class="text-muted" style="font-size:12px;">{{ $u->BillingPeriod }}</td>
                        <td class="fw-mono">{{ $u->CurrReading - $u->PrevReading }}</td>
                        <td class="fw-mono text-muted">₱{{ number_format($u->RatePerUnit,2) }}/unit</td>
                        <td class="fw-mono text-accent" style="font-weight:700;">₱{{ number_format($u->TotalAmount,2) }}</td>
                        <td>
                            <div style="display:flex;gap:5px;">
                                <a href="{{ route('utilities.show',$u->UtilityID) }}" class="btn btn-ghost btn-sm btn-icon"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('utilities.edit',$u->UtilityID) }}" class="btn btn-primary btn-sm btn-icon"><i class="fas fa-pen"></i></a>
                                <button onclick="confirmDelete('{{ route('utilities.destroy',$u->UtilityID) }}')" class="btn btn-danger btn-sm btn-icon"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7"><div class="empty-state" style="padding:30px 20px;"><i class="fas fa-bolt"></i><p>No utility readings yet.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($utilities->hasPages()) <div class="pagination">{{ $utilities->withQueryString()->links('pagination::default') }}</div> @endif
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-chart-line" style="color:var(--accent3);margin-right:8px;"></i>Consumption Summary</span>
        </div>
        <div style="padding:16px;overflow-y:auto;max-height:600px;">
            @forelse($summary->groupBy('RoomID') as $roomId => $readings)
                @php $room = $rooms->find($roomId); @endphp
                <div style="margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--border);">
                    <div style="font-weight:700;margin-bottom:8px;color:var(--accent);">Room {{ $room->RoomNumber ?? '—' }}</div>
                    @foreach($readings as $r)
                        <div style="display:flex;justify-content:space-between;font-size:12px;padding:4px 0;margin-bottom:3px;">
                            <div>
                                <span class="badge" style="background:rgba(245,158,11,.15);color:#f59e0b;font-size:9px;">
                                    {{ $r->UtilityType }}
                                </span>
                                <span class="text-muted" style="margin-left:6px;">{{ $r->BillingPeriod }}</span>
                            </div>
                            <div>
                                <div class="fw-mono">{{ $r->Consumption }} units × ₱{{ $r->RatePerUnit }}</div>
                                <div class="text-accent fw-mono" style="font-weight:700;">= ₱{{ number_format($r->TotalAmount,2) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @empty
                <div style="text-align:center;padding:30px 20px;color:var(--muted);">
                    <p style="font-size:13px;">No utility data yet</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection