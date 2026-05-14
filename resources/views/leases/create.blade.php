@extends('layouts.app')
@section('title','New Lease')
@section('page-title','Create <span>Lease Agreement</span>')
@section('topbar-actions')<a href="{{ route('leases.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-file-contract" style="color:var(--accent3);margin-right:8px;"></i>Lease Details</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('leases.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Tenant *</label>
                <select name="TenantID" class="form-control @error('TenantID') is-invalid @enderror" required>
                    <option value="">Select tenant (without lease)</option>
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
                    <label class="form-label">Start Date *</label>
                    <input type="date" name="StartDate" class="form-control" value="{{ old('StartDate', now()->format('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">End Date *</label>
                    <input type="date" name="EndDate" class="form-control" value="{{ old('EndDate', now()->addYear()->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Security Deposit (₱) *</label>
                    <input type="number" name="SecurityDeposit" class="form-control" value="{{ old('SecurityDeposit') }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="Status" class="form-control">
                        <option value="Active">Active</option>
                        <option value="Expired">Expired</option>
                        <option value="Terminated">Terminated</option>
                    </select>
                </div>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('leases.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create Lease</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection