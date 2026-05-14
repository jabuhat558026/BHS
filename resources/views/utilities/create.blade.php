@extends('layouts.app')
@section('title','Record Utility Reading')
@section('page-title','Record <span>Utility Reading</span>')
@section('topbar-actions')
    <a href="{{ route('utilities.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-bolt" style="color:var(--accent);margin-right:8px;"></i>Utility Reading</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('utilities.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Room *</label>
                <select name="RoomID" class="form-control @error('RoomID') is-invalid @enderror" required>
                    <option value="">Select room</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->RoomID }}" {{ old('RoomID')==$room->RoomID?'selected':'' }}>
                            Room {{ $room->RoomNumber }} ({{ $room->RoomType }})
                        </option>
                    @endforeach
                </select>
                @error('RoomID')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Utility Type *</label>
                <select name="UtilityType" class="form-control @error('UtilityType') is-invalid @enderror" required>
                    <option value="">Select type</option>
                    <option value="Electricity" {{ old('UtilityType')==='Electricity'?'selected':'' }}>Electricity (kWh)</option>
                    <option value="Water" {{ old('UtilityType')==='Water'?'selected':'' }}>Water (m³)</option>
                    <option value="Internet" {{ old('UtilityType')==='Internet'?'selected':'' }}>Internet (Mbps)</option>
                </select>
                @error('UtilityType')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Previous Reading *</label>
                    <input type="number" name="PrevReading" class="form-control @error('PrevReading') is-invalid @enderror" value="{{ old('PrevReading') }}" step="0.01" min="0" placeholder="0.00" required>
                    @error('PrevReading')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Current Reading *</label>
                    <input type="number" name="CurrReading" class="form-control @error('CurrReading') is-invalid @enderror" value="{{ old('CurrReading') }}" step="0.01" min="0" placeholder="0.00" required>
                    @error('CurrReading')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Rate Per Unit (₱) *</label>
                    <input type="number" name="RatePerUnit" class="form-control @error('RatePerUnit') is-invalid @enderror" value="{{ old('RatePerUnit') }}" step="0.01" min="0" required>
                    @error('RatePerUnit')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Reading Date *</label>
                    <input type="date" name="Date" class="form-control @error('Date') is-invalid @enderror" value="{{ old('Date', now()->format('Y-m-d')) }}" required>
                    @error('Date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Billing Period *</label>
                <input type="text" name="BillingPeriod" class="form-control @error('BillingPeriod') is-invalid @enderror" value="{{ old('BillingPeriod', now()->format('F Y')) }}" placeholder="e.g., May 2026" required>
                @error('BillingPeriod')<span class="invalid-feedback">{{ $message }}</span>@enderror
                <small class="text-muted" style="margin-top:4px;display:block;">⚡ Amount will be automatically calculated: (Current - Previous) × Rate</small>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('utilities.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Record Reading</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection