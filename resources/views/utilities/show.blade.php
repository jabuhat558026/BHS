@extends('layouts.app')
@section('title','Utility Reading')
@section('page-title','<span>Utility Reading</span> Details')
@section('topbar-actions')
    <a href="{{ route('utilities.edit', $utility->UtilityID) }}" class="btn btn-primary"><i class="fas fa-pen"></i> Edit</a>
    <a href="{{ route('utilities.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:700px;margin:0 auto;">
<div class="card">
    <div class="card-header">
        <span class="card-title">Reading Details</span>
        @php
            $badgeClass = $utility->UtilityType === 'Electricity' ? 'badge-amber' : ($utility->UtilityType === 'Water' ? 'badge-blue' : 'badge-purple');
        @endphp
        <span class="badge {{ $badgeClass }}">{{ $utility->UtilityType }}</span>
    </div>
    <div class="card-body">
        <div class="grid-2">
            <div>
                <div class="text-muted" style="font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:12px;">Room & Period</div>
                <div style="font-size:16px;font-weight:700;margin-bottom:4px;">
                    <a href="{{ route('rooms.show', $utility->RoomID) }}" class="text-accent">Room {{ $utility->room->RoomNumber ?? '—' }}</a>
                </div>
                <div class="text-muted">{{ $utility->room->RoomType ?? '' }}</div>
                <div style="margin-top:12px;font-size:13px;">
                    <span class="text-muted">Period:</span> <span class="fw-mono">{{ $utility->BillingPeriod }}</span>
                </div>
                <div style="font-size:13px;">
                    <span class="text-muted">Date:</span> <span class="fw-mono">{{ $utility->Date->format('F d, Y') }}</span>
                </div>
            </div>
            <div>
                <div class="text-muted" style="font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:12px;">Readings & Calculation</div>
                <table style="width:100%;font-size:13px;line-height:1.8;">
                    <tr><td class="text-muted">Previous</td><td class="fw-mono text-right" style="text-align:right;">{{ $utility->PrevReading }}</td></tr>
                    <tr><td class="text-muted">Current</td><td class="fw-mono text-right" style="text-align:right;">{{ $utility->CurrReading }}</td></tr>
                    <tr style="border-top:1px solid var(--border);border-bottom:1px solid var(--border);"><td style="font-weight:600;">Consumption</td><td class="fw-mono text-accent" style="font-weight:700;text-align:right;">{{ $utility->CurrReading - $utility->PrevReading }} units</td></tr>
                    <tr><td class="text-muted">Rate/Unit</td><td class="fw-mono text-right" style="text-align:right;">₱{{ number_format($utility->RatePerUnit,2) }}</td></tr>
                    <tr style="border-top:1px solid var(--border);"><td style="font-weight:600;">Total Amount</td><td class="fw-mono text-accent" style="font-weight:700;font-size:16px;text-align:right;">₱{{ number_format($utility->TotalAmount,2) }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
@endsection