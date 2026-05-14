@extends('layouts.app')
@section('title','Payment Details')
@section('page-title','<span>Payment</span> Details')
@section('topbar-actions')
    <a href="{{ route('payments.edit', $payment->PaymentID) }}" class="btn btn-primary"><i class="fas fa-pen"></i> Edit</a>
    <a href="{{ route('payments.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:700px;margin:0 auto;">
<div class="card">
    <div class="card-header">
        <span class="card-title">Payment Record</span>
        @if($payment->Status==='Paid') <span class="badge badge-green">✓ Paid</span>
        @elseif($payment->Status==='Pending') <span class="badge badge-amber">Pending</span>
        @else <span class="badge badge-red">Overdue</span> @endif
    </div>
    <div class="card-body">
        <div class="grid-2">
            <div>
                <div class="text-muted" style="font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:12px;">Tenant</div>
                <div style="font-size:18px;font-weight:700;">{{ $payment->tenant->full_name ?? '—' }}</div>
                <div class="text-muted">{{ $payment->tenant->ContactNum ?? '' }}</div>
                <div class="mt-1">
                    <span class="text-accent fw-mono">Room {{ $payment->tenant->room->RoomNumber ?? '—' }}</span>
                    <div class="text-muted" style="font-size:12px;">Monthly Rate: ₱{{ number_format($payment->tenant->room->MonthlyRate ?? 0, 0) }}</div>
                </div>
            </div>
            <div>
                <div class="text-muted" style="font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:12px;">Payment Details</div>
                <table style="width:100%;font-size:13px;line-height:2;">
                    <tr><td class="text-muted">Amount</td><td class="fw-mono text-accent" style="font-weight:700;font-size:18px;">₱{{ number_format($payment->Amount,2) }}</td></tr>
                    <tr><td class="text-muted">Type</td><td class="fw-mono"><span class="badge badge-blue">{{ $payment->PaymentType }}</span></td></tr>
                    <tr><td class="text-muted">Method</td><td class="fw-mono">{{ $payment->PaymentMethod }}</td></tr>
                    <tr><td class="text-muted">Date</td><td class="fw-mono">{{ $payment->Date->format('F d, Y') }}</td></tr>
                    <tr style="border-top:1px solid var(--border);"><td class="text-muted">Status</td><td>
                        @if($payment->Status==='Paid') <span class="badge badge-green">Paid</span>
                        @elseif($payment->Status==='Pending') <span class="badge badge-amber">Pending</span>
                        @else <span class="badge badge-red">Overdue</span> @endif
                    </td></tr>
                </table>
            </div>
        </div>
        @if($payment->Notes)
        <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--border);">
            <div class="text-muted" style="font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:8px;">Notes</div>
            <div style="background:var(--bg);padding:12px 14px;border-radius:8px;border-left:3px solid var(--accent);font-size:13px;line-height:1.6;">
                {{ $payment->Notes }}
            </div>
        </div>
        @endif
    </div>
</div>
</div>
@endsection