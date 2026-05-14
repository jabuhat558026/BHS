@extends('layouts.app')
@section('title','Edit Room')
@section('page-title','Edit <span>Room {{ $room->RoomNumber }}</span>')
@section('topbar-actions')
    <a href="{{ route('rooms.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-pen" style="color:var(--accent);margin-right:8px;"></i>Edit Room</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('rooms.update', $room->RoomID) }}">
            @csrf @method('PUT')
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Room Number *</label>
                    <input type="text" name="RoomNumber" class="form-control @error('RoomNumber') is-invalid @enderror" value="{{ old('RoomNumber', $room->RoomNumber) }}" required>
                    @error('RoomNumber')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Room Type *</label>
                    <select name="RoomType" class="form-control" required>
                        <option value="Single" {{ old('RoomType',$room->RoomType)==='Single'?'selected':'' }}>Single — ₱2,500/mo</option>
                        <option value="Double" {{ old('RoomType',$room->RoomType)==='Double'?'selected':'' }}>Double — ₱3,500/mo</option>
                    </select>
                </div>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Monthly Rate (₱) *</label>
                    <input type="number" name="MonthlyRate" class="form-control" value="{{ old('MonthlyRate', $room->MonthlyRate) }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="Status" class="form-control">
                        @foreach(['Available','Occupied','Maintenance'] as $s)
                            <option value="{{ $s }}" {{ old('Status',$room->Status)===$s?'selected':'' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Owner *</label>
                <select name="OwnerID" class="form-control" required>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->OwnerID }}" {{ old('OwnerID',$room->OwnerID)==$owner->OwnerID?'selected':'' }}>{{ $owner->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('rooms.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Room</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection