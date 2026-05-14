<?php
namespace App\Http\Controllers;
use App\Models\{Payment, Tenant};
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('tenant.room');
        if ($request->filled('status')) $query->where('Status', $request->status);
        if ($request->filled('type'))   $query->where('PaymentType', $request->type);
        if ($request->filled('search')) {
            $query->whereHas('tenant', fn($q)=>$q->where('FirstName','like','%'.$request->search.'%')->orWhere('LastName','like','%'.$request->search.'%'));
        }
        $payments = $query->orderByDesc('Date')->paginate(15)->withQueryString();
        $totals = [
            'paid'    => Payment::where('Status','Paid')->sum('Amount'),
            'pending' => Payment::where('Status','Pending')->sum('Amount'),
            'overdue' => Payment::where('Status','Overdue')->sum('Amount'),
        ];
        return view('payments.index', compact('payments','totals'));
    }

    public function create()
    {
        $tenants = Tenant::where('Status','Active')->with('room')->get();
        return view('payments.create', compact('tenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'TenantID'     => 'required|exists:tenants,TenantID',
            'Amount'       => 'required|numeric|min:0',
            'Date'         => 'required|date',
            'PaymentMethod'=> 'required|in:Cash,Bank Transfer,GCash,Maya',
            'PaymentType'  => 'required|in:Rent,Deposit,Utility,Other',
            'Status'       => 'required|in:Paid,Pending,Overdue',
        ]);
        Payment::create($request->only('TenantID','Amount','Date','PaymentMethod','PaymentType','Status','Notes'));
        return redirect()->route('payments.index')->with('success','Payment recorded successfully!');
    }

    public function show(Payment $payment)
    {
        $payment->load('tenant.room');
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $tenants = Tenant::where('Status','Active')->with('room')->get();
        return view('payments.edit', compact('payment','tenants'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'TenantID'     => 'required|exists:tenants,TenantID',
            'Amount'       => 'required|numeric|min:0',
            'Date'         => 'required|date',
            'PaymentMethod'=> 'required|in:Cash,Bank Transfer,GCash,Maya',
            'PaymentType'  => 'required|in:Rent,Deposit,Utility,Other',
            'Status'       => 'required|in:Paid,Pending,Overdue',
        ]);
        $payment->update($request->only('TenantID','Amount','Date','PaymentMethod','PaymentType','Status','Notes'));
        return redirect()->route('payments.index')->with('success','Payment updated!');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success','Payment deleted.');
    }
}