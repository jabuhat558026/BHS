@extends('layouts.app')
@section('title','Record Expense')
@section('page-title','Record <span>New Expense</span>')
@section('topbar-actions')
    <a href="{{ route('expenses.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-receipt" style="color:var(--danger);margin-right:8px;"></i>Expense Details</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('expenses.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Description *</label>
                <input type="text" name="Description" class="form-control @error('Description') is-invalid @enderror" value="{{ old('Description') }}" placeholder="e.g., Plumbing repair, Paint supplies" required>
                @error('Description')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Amount (₱) *</label>
                    <input type="number" name="Amount" class="form-control @error('Amount') is-invalid @enderror" value="{{ old('Amount') }}" step="0.01" min="0" required>
                    @error('Amount')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Expense Date *</label>
                    <input type="date" name="ExpenseDate" class="form-control @error('ExpenseDate') is-invalid @enderror" value="{{ old('ExpenseDate', now()->format('Y-m-d')) }}" required>
                    @error('ExpenseDate')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="Category" class="form-control @error('Category') is-invalid @enderror" required>
                        <option value="">Select category</option>
                        @foreach(['Repairs','Utilities','Supplies','Maintenance','Other'] as $c)
                            <option value="{{ $c }}" {{ old('Category')===$c?'selected':'' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                    @error('Category')<span class="invalid-feedback">{{ $message }}</span>@enderror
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
            </div>
            <div class="form-group">
                <label class="form-label">Related Room (Optional)</label>
                <select name="RoomID" class="form-control">
                    <option value="">Not related to any room</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->RoomID }}" {{ old('RoomID')==$room->RoomID?'selected':'' }}>
                            Room {{ $room->RoomNumber }} ({{ $room->RoomType }})
                        </option>
                    @endforeach
                </select>
                <small class="text-muted" style="margin-top:4px;display:block;">Link to a specific room for tracking repairs/maintenance.</small>
            </div>
            <div class="form-group">
                <label class="form-label">Notes (Optional)</label>
                <textarea name="Notes" class="form-control" placeholder="Add any additional notes..." rows="3">{{ old('Notes') }}</textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('expenses.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Record Expense</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection