@extends('layouts.app')
@section('title','Edit Utility Reading')
@section('page-title','Edit <span>Utility Reading</span>')
@section('topbar-actions')
    <a href="{{ route('utilities.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-pen" style="color:var(--accent);margin-right:8px;"></i>Edit Reading</span></div>
    <div class="card-body">
        <div class="alert alert-warn" style="margin-bottom:20px;font-size:12px;">
            <i class="fas fa-info-circle"></i> Room: <strong>{{ $utility->room->RoomNumber ?? '—' }}</strong>
        </div>
        <form method="POST" action="{{ route('utilities.update', $utility->UtilityID) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Utility Type *</label>
                <select name="UtilityType" class="form-control" required>
                    <option value="Electricity" {{ old('UtilityType',$utility->UtilityType)==='Electricity'?'selected':'' }}>Electricity</option>
                    <option value="Water" {{ old('UtilityType',$utility->UtilityType)==='Water'?'selected':'' }}>Water</option>
                    <option value="Internet" {{ old('UtilityType',$utility->UtilityType)==='Internet'?'selected':'' }}>Internet</option>
                </select>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Previous Reading *</label>
                    <input type="number" name="PrevReading" class="form-control" value="{{ old('PrevReading',$utility->PrevReading) }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Current Reading *</label>
                    <input type="number" name="CurrReading" class="form-control" value="{{ old('CurrReading',$utility->CurrReading) }}" step="0.01" min="0" required>
                </div>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Rate Per Unit (₱) *</label>
                    <input type="number" name="RatePerUnit" class="form-control" value="{{ old('RatePerUnit',$utility->RatePerUnit) }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Reading Date *</label>
                    <input type="date" name="Date" class="form-control" value="{{ old('Date',$utility->Date->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Billing Period *</label>
                <input type="text" name="BillingPeriod" class="form-control" value="{{ old('BillingPeriod',$utility->BillingPeriod) }}" required>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('utilities.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Reading</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection