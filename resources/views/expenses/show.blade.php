@extends('layouts.app')
@section('title','Expense Details')
@section('page-title','Expense <span>#{{ $expense->ExpenseID }}</span>')
@section('topbar-actions')
    <a href="{{ route('expenses.edit', $expense->ExpenseID) }}" class="btn btn-primary"><i class="fas fa-pen"></i> Edit</a>
    <a href="{{ route('expenses.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:700px;margin:0 auto;">
<div class="card">
    <div class="card-header">
        <span class="card-title">Expense Record</span>
        @php
            $badgeClass = match($expense->Category) {
                'Repairs' => 'badge-red',
                'Maintenance' => 'badge-amber',
                'Utilities' => 'badge-blue',
                'Supplies' => 'badge-purple',
                default => 'badge-gray'
            };
        @endphp
        <span class="badge {{ $badgeClass }}">{{ $expense->Category }}</span>
    </div>
    <div class="card-body">
        <div class="grid-2">
            <div>
                <div class="text-muted" style="font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:12px;">Description</div>
                <div style="font-size:16px;font-weight:700;margin-bottom:16px;">{{ $expense->Description }}</div>
                
                <div class="text-muted" style="font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:12px;margin-top:20px;">Details</div>
                <table style="width:100%;font-size:13px;">
                    <tr><td class="text-muted" style="padding:6px 0;width:40%;">Amount</td><td class="fw-mono text-red" style="font-weight:700;font-size:16px;">₱{{ number_format($expense->Amount,2) }}</td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;">Date</td><td class="fw-mono">{{ $expense->ExpenseDate->format('F d, Y') }}</td></tr>
                    <tr><td class="text-muted" style="padding:6px 0;">Recorded By</td><td>{{ $expense->owner->full_name ?? '—' }}</td></tr>
                    @if($expense->room)
                    <tr><td class="text-muted" style="padding:6px 0;">Related Room</td><td><a href="{{ route('rooms.show', $expense->RoomID) }}" class="text-accent">Room {{ $expense->room->RoomNumber }}</a></td></tr>
                    @endif
                    <tr><td class="text-muted" style="padding:6px 0;">Created</td><td class="text-muted" style="font-size:12px;">{{ $expense->created_at->format('M d, Y') }}</td></tr>
                </table>
            </div>
            <div>
                <div class="text-muted" style="font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:12px;">Notes</div>
                @if($expense->Notes)
                    <div style="background:var(--bg);padding:14px;border-radius:8px;border-left:3px solid var(--accent);line-height:1.6;">
                        {{ $expense->Notes }}
                    </div>
                @else
                    <div class="text-muted" style="font-style:italic;">No notes added.</div>
                @endif
            </div>
        </div>
    </div>
</div>
</div>
@endsection