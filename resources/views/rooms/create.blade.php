@extends('layouts.app')
@section('title','Add Room')
@section('page-title','Add <span>New Room</span>')
@section('topbar-actions')
    <a href="{{ route('rooms.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-door-open" style="color:var(--accent);margin-right:8px;"></i>Room Details</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('rooms.store') }}">
            @csrf
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Room Number *</label>
                    <input type="text" name="RoomNumber" class="form-control @error('RoomNumber') is-invalid @enderror" value="{{ old('RoomNumber') }}" placeholder="e.g. 101" required>
                    @error('RoomNumber')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Room Type *</label>
                    <select name="RoomType" class="form-control @error('RoomType') is-invalid @enderror" required>
                        <option value="">Select type</option>
                        <option value="Single" {{ old('RoomType')==='Single'?'selected':'' }}>Single — ₱2,500/mo</option>
                        <option value="Double" {{ old('RoomType')==='Double'?'selected':'' }}>Double — ₱3,500/mo</option>
                    </select>
                    @error('RoomType')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Monthly Rate (₱) *</label>
                    <input type="number" name="MonthlyRate" class="form-control @error('MonthlyRate') is-invalid @enderror" value="{{ old('MonthlyRate') }}" step="0.01" min="0" placeholder="3500.00" required>
                    @error('MonthlyRate')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="Status" class="form-control">
                        <option value="Available" {{ old('Status')==='Available'?'selected':'' }}>Available</option>
                        <option value="Occupied"  {{ old('Status')==='Occupied'?'selected':'' }}>Occupied</option>
                        <option value="Maintenance" {{ old('Status')==='Maintenance'?'selected':'' }}>Maintenance</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Owner *</label>
                <select name="OwnerID" class="form-control @error('OwnerID') is-invalid @enderror" required>
                    <option value="">Select owner</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->OwnerID }}" {{ old('OwnerID')==$owner->OwnerID?'selected':'' }}>{{ $owner->full_name }}</option>
                    @endforeach
                </select>
                @error('OwnerID')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
                <a href="{{ route('rooms.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Room</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection