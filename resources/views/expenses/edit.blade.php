@extends('layouts.app')
@section('title','Edit Expense')
@section('page-title','Edit <span>Expense #{{ $expense->ExpenseID }}</span>')
@section('topbar-actions')
    <a href="{{ route('expenses.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a>
@endsection
@section('content')
<div style="max-width:640px;margin:0 auto;">
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-pen" style="color:var(--accent);margin-right:8px;"></i>Edit Expense</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('expenses.update', $expense->ExpenseID) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Description *</label>
                <input type="text" name="Description" class="form-control" value="{{ old('Description', $expense->Description) }}" required>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Amount (₱) *</label>
                    <input type="number" name="Amount" class="form-control" value="{{ old('Amount', $expense->Amount) }}" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Expense Date *</label>
                    <input type="date" name="ExpenseDate" class="form-control" value="{{ old('ExpenseDate', $expense->ExpenseDate->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="Category" class="form-control" required>
                        @foreach(['Repairs','Utilities','Supplies','Maintenance','Other'] as $c)
                            <option value="{{ $c }}" {{ old('Category',$expense->Category)===$c?'selected':'' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Owner *</label>
                    <select name="OwnerID" class="form-control" required>
                        @foreach($owners as $owner)
                            <option value="{{ $owner->OwnerID }}" {{ old('OwnerID',$expense->OwnerID)==$owner->OwnerID?'selected':'' }}>{{ $owner->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Related Room (Optional)</label>
                <select name="RoomID" class="form-control">
                    <option value="">Not related to any room</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->RoomID }}" {{ old('RoomID',$expense->RoomID)==$room->RoomID?'selected':'' }}>
                            Room {{ $room->RoomNumber }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Notes (Optional)</label>
                <textarea name="Notes" class="form-control" rows="3">{{ old('Notes', $expense->Notes) }}</textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('expenses.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Expense</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection