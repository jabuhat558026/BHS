<?php
namespace App\Http\Controllers;
use App\Models\{Expense, Owner, Room};
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['owner','room']);
        if ($request->filled('category')) $query->where('Category', $request->category);
        if ($request->filled('search')) $query->where('Description','like','%'.$request->search.'%');
        $expenses = $query->orderByDesc('ExpenseDate')->paginate(15)->withQueryString();
        $summary  = DB::table('view_expense_summary')->get();
        $totalThisMonth = Expense::whereMonth('ExpenseDate',now()->month)->whereYear('ExpenseDate',now()->year)->sum('Amount');
        return view('expenses.index', compact('expenses','summary','totalThisMonth'));
    }

    public function create()
    {
        $owners = Owner::all();
        $rooms  = Room::orderBy('RoomNumber')->get();
        return view('expenses.create', compact('owners','rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Description' => 'required|string|max:255',
            'Amount'      => 'required|numeric|min:0',
            'ExpenseDate' => 'required|date',
            'Category'    => 'required|in:Repairs,Utilities,Supplies,Maintenance,Other',
            'OwnerID'     => 'required|exists:owners,OwnerID',
            'RoomID'      => 'nullable|exists:rooms,RoomID',
        ]);
        Expense::create($request->only('Description','Amount','ExpenseDate','Category','Notes','OwnerID','RoomID'));
        return redirect()->route('expenses.index')->with('success','Expense recorded!');
    }

    public function show(Expense $expense)
    {
        $expense->load(['owner','room']);
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $owners = Owner::all();
        $rooms  = Room::orderBy('RoomNumber')->get();
        return view('expenses.edit', compact('expense','owners','rooms'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'Description' => 'required|string|max:255',
            'Amount'      => 'required|numeric|min:0',
            'ExpenseDate' => 'required|date',
            'Category'    => 'required|in:Repairs,Utilities,Supplies,Maintenance,Other',
            'OwnerID'     => 'required|exists:owners,OwnerID',
            'RoomID'      => 'nullable|exists:rooms,RoomID',
        ]);
        $expense->update($request->only('Description','Amount','ExpenseDate','Category','Notes','OwnerID','RoomID'));
        return redirect()->route('expenses.index')->with('success','Expense updated!');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success','Expense deleted.');
    }
}