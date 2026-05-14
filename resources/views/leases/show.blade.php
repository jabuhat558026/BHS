@extends('layouts.app')
@section('title','Lease Details')
@section('page-title','Lease <span>#{{ $lease->LeaseID }}</span>')
@section('topbar-actions')
    <a href="{{ route('leases.edit', $lease->LeaseID) }}" class="btn btn-primary"><i class="fas fa-pen"></i> Edit</a>
    <a href="{{ route('leases.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:700px;margin:0 auto;">
<div class="card">
    <div class="card-header">
        <span class="card-title">Lease Agreement</span>
        @if($lease->Status==='Active') <span class="badge badge-green">Active</span>
        @elseif($lease->Status==='Expired') <span class="badge badge-red">Expired</span>
        @else <span class="badge badge-gray">Terminated</span> @endif
    </div>
    <div class="card-body">
        <div class="grid-2">
            <div>
                <div class="text-muted" style="font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:12px;">Tenant</div>
                <div style="font-size:18px;font-weight:700;">{{ $lease->tenant->full_name ?? '—' }}</div>
                <div class="text-muted">{{ $lease->tenant->ContactNum ?? '' }}</div>
                <div class="mt-1"><span class="text-accent fw-mono">Room {{ $lease->tenant->room->RoomNumber ?? '—' }}</span> — {{ $lease->tenant->room->RoomType ?? '' }}</div>
                <div class="text-muted" style="font-size:12px;">Owner: {{ $lease->tenant->room->owner->full_name ?? '—' }}</div>
            </div>
            <div>
                <div class="text-muted" style="font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:12px;">Terms</div>
                <table style="width:100%;">
                    <tr><td class="text-muted" style="font-size:12px;padding:4px 0;">Start Date</td><td class="fw-mono">{{ $lease->StartDate->format('F d, Y') }}</td></tr>
                    <tr><td class="text-muted" style="font-size:12px;padding:4px 0;">End Date</td><td class="fw-mono">{{ $lease->EndDate->format('F d, Y') }}</td></tr>
                    <tr><td class="text-muted" style="font-size:12px;padding:4px 0;">Duration</td><td class="fw-mono">{{ $lease->StartDate->diffInMonths($lease->EndDate) }} months</td></tr>
                    <tr><td class="text-muted" style="font-size:12px;padding:4px 0;">Security Deposit</td><td class="fw-mono text-accent" style="font-weight:700;">₱{{ number_format($lease->SecurityDeposit,2) }}</td></tr>
                    <tr><td class="text-muted" style="font-size:12px;padding:4px 0;">Monthly Rate</td><td class="fw-mono text-green">₱{{ number_format($lease->tenant->room->MonthlyRate ?? 0,2) }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
@endsection