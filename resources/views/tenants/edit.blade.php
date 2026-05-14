@extends('layouts.app')
@section('title','Edit Tenant')
@section('page-title','Edit <span>{{ $tenant->full_name }}</span>')
@section('topbar-actions')<a href="{{ route('tenants.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-user-pen" style="color:var(--accent);margin-right:8px;"></i>Edit Tenant</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('tenants.update', $tenant->TenantID) }}">
            @csrf @method('PUT')
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="FirstName" class="form-control" value="{{ old('FirstName',$tenant->FirstName) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="LastName" class="form-control" value="{{ old('LastName',$tenant->LastName) }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Contact Number *</label>
                <input type="text" name="ContactNum" class="form-control" value="{{ old('ContactNum',$tenant->ContactNum) }}" required>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Room *</label>
                    <select name="RoomID" class="form-control" required>
                        @foreach($rooms as $room)
                            <option value="{{ $room->RoomID }}" {{ old('RoomID',$tenant->RoomID)==$room->RoomID?'selected':'' }}>
                                Room {{ $room->RoomNumber }} ({{ $room->Status }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="Status" class="form-control">
                        @foreach(['Active','Inactive','Moved Out'] as $s)
                            <option value="{{ $s }}" {{ old('Status',$tenant->Status)===$s?'selected':'' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted" style="margin-top:4px;display:block;">⚡ "Moved Out" triggers room availability update.</small>
                </div>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('tenants.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Tenant</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection