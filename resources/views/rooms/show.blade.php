@extends('layouts.app')
@section('title','Room '.$room->RoomNumber)
@section('page-title','Room <span>{{ $room->RoomNumber }}</span> Details')
@section('topbar-actions')
    <a href="{{ route('rooms.edit', $room->RoomID) }}" class="btn btn-primary"><i class="fas fa-pen"></i> Edit</a>
    <a href="{{ route('rooms.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div class="grid-2">
    <div>
        <div class="card mb-2">
            <div class="card-header"><span class="card-title">Room Info</span>
                @if($room->Status === 'Occupied') <span class="badge badge-green">● Occupied</span>
                @elseif($room->Status === 'Available') <span class="badge badge-amber">Available</span>
                @else <span class="badge badge-red">Maintenance</span> @endif
            </div>
            <div class="card-body">
                <table style="width:100%;">
                    <tr><td class="text-muted" style="padding:6px 0;font-size:12px;width:40%;">Room Number</td><td class="fw-mono text-accent" style="font-size:18px;font-weight:700;">{{ $room->RoomNumber }}</td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;font-size:12px;">Type</td><td>{{ $room->RoomType }}</td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;font-size:12px;">Monthly Rate</td><td class="fw-mono text-green" style="font-weight:700;">₱{{ number_format($room->MonthlyRate,2) }}</td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;font-size:12px;">Owner</td><td>{{ $room->owner->full_name ?? '—' }}</td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;font-size:12px;">Contact</td><td>{{ $room->owner->ContactNum ?? '—' }}</td></tr>
                </table>
            </div>
        </div>

        <div class="card mb-2">
            <div class="card-header">
                <span class="card-title">Tenants ({{ $room->tenants->count() }})</span>
                <a href="{{ route('tenants.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Name</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($room->tenants as $t)
                        <tr>
                            <td>
                                <div style="font-weight:600;">{{ $t->full_name }}</div>
                                <div class="text-muted" style="font-size:11px;">{{ $t->ContactNum }}</div>
                            </td>
                            <td>
                                @if($t->Status==='Active') <span class="badge badge-green">Active</span>
                                @elseif($t->Status==='Inactive') <span class="badge badge-gray">Inactive</span>
                                @else <span class="badge badge-red">Moved Out</span> @endif
                            </td>
                            <td><a href="{{ route('tenants.show', $t->TenantID) }}" class="btn btn-ghost btn-sm"><i class="fas fa-eye"></i></a></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-muted" style="text-align:center;padding:20px;">No tenants</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div>
        <div class="card mb-2">
            <div class="card-header">
                <span class="card-title">Utility Readings</span>
                <a href="{{ route('utilities.create') }}" class="btn btn-ghost btn-sm"><i class="fas fa-plus"></i></a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Period</th><th>Type</th><th>Consumption</th><th>Amount</th></tr></thead>
                    <tbody>
                        @forelse($room->utilities as $u)
                        <tr>
                            <td class="fw-mono" style="font-size:11px;">{{ $u->BillingPeriod }}</td>
                            <td><span class="badge {{ $u->UtilityType==='Electricity'?'badge-amber':($u->UtilityType==='Water'?'badge-blue':'badge-purple') }}">{{ $u->UtilityType }}</span></td>
                            <td class="fw-mono">{{ $u->consumption }} units</td>
                            <td class="fw-mono text-red">₱{{ number_format($u->TotalAmount,2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-muted" style="text-align:center;padding:16px;">No readings</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Expenses</span>
                <a href="{{ route('expenses.create') }}" class="btn btn-ghost btn-sm"><i class="fas fa-plus"></i></a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Description</th><th>Category</th><th>Amount</th><th>Date</th></tr></thead>
                    <tbody>
                        @forelse($room->expenses as $e)
                        <tr>
                            <td style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $e->Description }}</td>
                            <td><span class="badge badge-gray" style="font-size:10px;">{{ $e->Category }}</span></td>
                            <td class="fw-mono text-red">₱{{ number_format($e->Amount,0) }}</td>
                            <td class="text-muted fw-mono" style="font-size:11px;">{{ $e->ExpenseDate->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-muted" style="text-align:center;padding:16px;">No expenses</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection