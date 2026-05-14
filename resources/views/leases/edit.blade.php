@extends('layouts.app')
@section('title','Edit Lease')
@section('page-title','Edit <span>Lease #{{ $lease->LeaseID }}</span>')
@section('topbar-actions')<a href="{{ route('leases.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-file-pen" style="color:var(--accent);margin-right:8px;"></i>Edit Lease</span></div>
    <div class="card-body">
        <div class="alert alert-warn" style="margin-bottom:20px;font-size:12px;">
            <i class="fas fa-info-circle"></i> Tenant: <strong>{{ $lease->tenant->full_name ?? '—' }}</strong>
        </div>
        <form method="POST" action="{{ route('leases.update', $lease->LeaseID) }}">
            @csrf @method('PUT')
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Start Date *</label>
                    <input type="date" name="StartDate" class="form-control" value="{{ old('StartDate', $lease->StartDate->format('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">End Date *</label>
                    <input type="date" name="EndDate" class="form-control" value="{{ old('EndDate', $lease->EndDate->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Security Deposit (₱) *</label>
                    <input type="number" name="SecurityDeposit" class="form-control" value="{{ old('SecurityDeposit', $lease->SecurityDeposit) }}" step="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="Status" class="form-control">
                        @foreach(['Active','Expired','Terminated'] as $s)
                            <option value="{{ $s }}" {{ old('Status',$lease->Status)===$s?'selected':'' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('leases.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Lease</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection