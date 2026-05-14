@extends('layouts.app')
@section('title','Record Payment')
@section('page-title','Record <span>New Payment</span>')
@section('topbar-actions')
    <a href="{{ route('payments.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-money-bill-wave" style="color:var(--accent2);margin-right:8px;"></i>Payment Details</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Tenant *</label>
                <select name="TenantID" class="form-control @error('TenantID') is-invalid @enderror" required>
                    <option value="">Select tenant</option>
                    @foreach($tenants as $t)
                        <option value="{{ $t->TenantID }}" {{ old('TenantID')==$t->TenantID?'selected':'' }}>
                            {{ $t->full_name }} — Room {{ $t->room->RoomNumber ?? '?' }}
                        </option>
                    @endforeach
                </select>
                @error('TenantID')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Amount (₱) *</label>
                    <input type="number" name="Amount" class="form-control @error('Amount') is-invalid @enderror" value="{{ old('Amount') }}" step="0.01" min="0" required>
                    @error('Amount')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Payment Date *</label>
                    <input type="date" name="Date" class="form-control @error('Date') is-invalid @enderror" value="{{ old('Date', now()->format('Y-m-d')) }}" required>
                    @error('Date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Payment Type *</label>
                    <select name="PaymentType" class="form-control @error('PaymentType') is-invalid @enderror" required>
                        <option value="">Select type</option>
                        @foreach(['Rent','Deposit','Utility','Other'] as $t)
                            <option value="{{ $t }}" {{ old('PaymentType')===$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    @error('PaymentType')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Payment Method *</label>
                    <select name="PaymentMethod" class="form-control @error('PaymentMethod') is-invalid @enderror" required>
                        <option value="">Select method</option>
                        @foreach(['Cash','Bank Transfer','GCash','Maya'] as $m)
                            <option value="{{ $m }}" {{ old('PaymentMethod')===$m?'selected':'' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                    @error('PaymentMethod')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select name="Status" class="form-control @error('Status') is-invalid @enderror" required>
                    <option value="">Select status</option>
                    <option value="Paid" {{ old('Status')==='Paid'?'selected':'' }}>Paid</option>
                    <option value="Pending" {{ old('Status')==='Pending'?'selected':'' }}>Pending</option>
                    <option value="Overdue" {{ old('Status')==='Overdue'?'selected':'' }}>Overdue</option>
                </select>
                @error('Status')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Notes (Optional)</label>
                <textarea name="Notes" class="form-control" placeholder="Add any notes..." rows="2">{{ old('Notes') }}</textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('payments.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Record Payment</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection