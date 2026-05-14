@extends('layouts.app')
@section('title','Edit Payment')
@section('page-title','Edit <span>Payment #{{ $payment->PaymentID }}</span>')
@section('topbar-actions')
    <a href="{{ route('payments.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-pen" style="color:var(--accent);margin-right:8px;"></i>Edit Payment</span></div>
    <div class="card-body">
        <div class="alert alert-warn" style="margin-bottom:20px;font-size:12px;">
            <i class="fas fa-info-circle"></i> Tenant: <strong>{{ $payment->tenant->full_name ?? '—' }}</strong>
        </div>
        <form method="POST" action="{{ route('payments.update', $payment->PaymentID) }}">
            @csrf @method('PUT')
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Amount (₱) *</label>
                    <input type="number" name="Amount" class="form-control" value="{{ old('Amount', $payment->Amount) }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Payment Date *</label>
                    <input type="date" name="Date" class="form-control" value="{{ old('Date', $payment->Date->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Payment Type *</label>
                    <select name="PaymentType" class="form-control" required>
                        @foreach(['Rent','Deposit','Utility','Other'] as $t)
                            <option value="{{ $t }}" {{ old('PaymentType',$payment->PaymentType)===$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Payment Method *</label>
                    <select name="PaymentMethod" class="form-control" required>
                        @foreach(['Cash','Bank Transfer','GCash','Maya'] as $m)
                            <option value="{{ $m }}" {{ old('PaymentMethod',$payment->PaymentMethod)===$m?'selected':'' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select name="Status" class="form-control" required>
                    @foreach(['Paid','Pending','Overdue'] as $s)
                        <option value="{{ $s }}" {{ old('Status',$payment->Status)===$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Notes (Optional)</label>
                <textarea name="Notes" class="form-control" rows="2">{{ old('Notes', $payment->Notes) }}</textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('payments.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Payment</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection