@extends('layouts.app')
@section('title','Add Tenant')
@section('page-title','Add <span>New Tenant</span>')
@section('topbar-actions')<a href="{{ route('tenants.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-user-plus" style="color:var(--accent);margin-right:8px;"></i>Tenant Information</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('tenants.store') }}">
            @csrf
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="FirstName" class="form-control @error('FirstName') is-invalid @enderror" value="{{ old('FirstName') }}" required>
                    @error('FirstName')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="LastName" class="form-control @error('LastName') is-invalid @enderror" value="{{ old('LastName') }}" required>
                    @error('LastName')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Contact Number *</label>
                <input type="text" name="ContactNum" class="form-control" value="{{ old('ContactNum') }}" placeholder="09XXXXXXXXX" required>
            </div>
            <div class="form-group">
                <label class="form-label">Assign Room *</label>
                <select name="RoomID" class="form-control @error('RoomID') is-invalid @enderror" required>
                    <option value="">Select room</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->RoomID }}" {{ old('RoomID')==$room->RoomID?'selected':'' }}>
                            Room {{ $room->RoomNumber }} — {{ $room->RoomType }} — ₱{{ number_format($room->MonthlyRate,0) }}/mo [{{ $room->Status }}]
                        </option>
                    @endforeach
                </select>
                @error('RoomID')<span class="invalid-feedback">{{ $message }}</span>@enderror
                <small class="text-muted" style="margin-top:4px;display:block;">⚡ Room status will auto-update to "Occupied" via database trigger.</small>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('tenants.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Add Tenant</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection