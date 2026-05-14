@extends('layouts.app')
@section('title','Expenses')
@section('page-title','Expense Tracking')
@section('topbar-actions')
    <a href="{{ route('expenses.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Record Expense</a>
@endsection
@section('content')

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px;">
    <div class="stat-card red">
        <div class="stat-label">This Month Total</div>
        <div class="stat-value fw-mono" style="font-size:20px;">₱{{ number_format($totalThisMonth,0) }}</div>
        <div class="stat-icon"><i class="fas fa-receipt"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-label" style="font-size:10px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">By Category</div>
        @php $categories = $summary->unique('Category')->take(2); @endphp
        @forelse($categories as $cat)
            <div style="font-size:11px;padding:3px 0;display:flex;justify-content:space-between;">
                <span class="text-muted">{{ $cat->Category }}</span>
                <span class="fw-mono">₱{{ number_format($cat->TotalAmount,0) }}</span>
            </div>
        @empty
        @endforelse
        <div class="stat-icon"><i class="fas fa-bars-progress"></i></div>
    </div>
    <div class="stat-card orange">
        <div class="stat-label">Total Records</div>
        <div class="stat-value">{{ DB::table('expenses')->count() }}</div>
        <div class="stat-icon"><i class="fas fa-list-check"></i></div>
    </div>
</div>

<div class="filters-bar">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;width:100%;">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" name="search" class="form-control" placeholder="Search description..." value="{{ request('search') }}">
        </div>
        <select name="category" class="form-control" style="max-width:160px;">
            <option value="">All Categories</option>
            @foreach(['Repairs','Utilities','Supplies','Maintenance','Other'] as $c)
                <option value="{{ $c }}" {{ request('category')===$c?'selected':'' }}>{{ $c }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-ghost"><i class="fas fa-filter"></i> Filter</button>
        @if(request()->hasAny(['search','category'])) <a href="{{ route('expenses.index') }}" class="btn btn-outline">Clear</a> @endif
    </form>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-receipt" style="color:var(--danger);margin-right:8px;"></i>Recent Expenses</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Description</th><th>Category</th><th>Amount</th><th>Date</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($expenses as $e)
                    <tr>
                        <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $e->Description }}</td>
                        <td>
                            @php
                                $badgeClass = match($e->Category) {
                                    'Repairs' => 'badge-red',
                                    'Maintenance' => 'badge-amber',
                                    'Utilities' => 'badge-blue',
                                    'Supplies' => 'badge-purple',
                                    default => 'badge-gray'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}" style="font-size:10px;">{{ $e->Category }}</span>
                        </td>
                        <td class="fw-mono text-red" style="font-weight:700;">₱{{ number_format($e->Amount,2) }}</td>
                        <td class="text-muted fw-mono" style="font-size:12px;">{{ $e->ExpenseDate->format('M d, Y') }}</td>
                        <td>
                            <div style="display:flex;gap:5px;">
                                <a href="{{ route('expenses.show',$e->ExpenseID) }}" class="btn btn-ghost btn-sm btn-icon"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('expenses.edit',$e->ExpenseID) }}" class="btn btn-primary btn-sm btn-icon"><i class="fas fa-pen"></i></a>
                                <button onclick="confirmDelete('{{ route('expenses.destroy',$e->ExpenseID) }}')" class="btn btn-danger btn-sm btn-icon"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5"><div class="empty-state" style="padding:30px 20px;"><i class="fas fa-receipt"></i><p>No expenses recorded.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($expenses->hasPages()) <div class="pagination">{{ $expenses->withQueryString()->links('pagination::default') }}</div> @endif
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-chart-pie" style="color:var(--accent3);margin-right:8px;"></i>Expense Summary by Category</span>
        </div>
        <div style="padding:16px;overflow-y:auto;max-height:600px;">
            @forelse($summary->groupBy('Category') as $category => $items)
                <div style="margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--border);">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <div style="font-weight:600;">
                            @php
                                $badgeClass = match($category) {
                                    'Repairs' => 'badge-red',
                                    'Maintenance' => 'badge-amber',
                                    'Utilities' => 'badge-blue',
                                    'Supplies' => 'badge-purple',
                                    default => 'badge-gray'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}" style="margin-right:8px;">{{ $category }}</span>
                        </div>
                        <span class="fw-mono text-red" style="font-weight:700;">₱{{ number_format($items->sum('TotalAmount'),0) }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--muted);">
                        <span>{{ $items->count() }} record(s)</span>
                        <span>Last: {{ $items->first()->Month ?? '—' }}</span>
                    </div>
                </div>
            @empty
                <div style="text-align:center;padding:30px 20px;color:var(--muted);">
                    <p style="font-size:13px;">No expense data</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection