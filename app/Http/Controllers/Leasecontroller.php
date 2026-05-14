<?php
namespace App\Http\Controllers;
use App\Models\{Lease, Tenant};
use Illuminate\Http\Request;

class LeaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Lease::with('tenant.room');
        if ($request->filled('status')) $query->where('Status', $request->status);
        if ($request->filled('search')) {
            $query->whereHas('tenant', fn($q)=>$q->where('FirstName','like','%'.$request->search.'%')->orWhere('LastName','like','%'.$request->search.'%'));
        }
        $leases = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        return view('leases.index', compact('leases'));
    }

    public function create()
    {
        $tenants = Tenant::where('Status','Active')->doesntHave('lease')->with('room')->get();
        return view('leases.create', compact('tenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'TenantID'       => 'required|exists:tenants,TenantID|unique:leases,TenantID',
            'StartDate'      => 'required|date',
            'EndDate'        => 'required|date|after:StartDate',
            'SecurityDeposit'=> 'required|numeric|min:0',
        ]);
        Lease::create($request->only('TenantID','StartDate','EndDate','SecurityDeposit','Status'));
        return redirect()->route('leases.index')->with('success','Lease created successfully!');
    }

    public function show(Lease $lease)
    {
        $lease->load('tenant.room.owner');
        return view('leases.show', compact('lease'));
    }

    public function edit(Lease $lease)
    {
        $lease->load('tenant');
        return view('leases.edit', compact('lease'));
    }

    public function update(Request $request, Lease $lease)
    {
        $request->validate([
            'StartDate'      => 'required|date',
            'EndDate'        => 'required|date|after:StartDate',
            'SecurityDeposit'=> 'required|numeric|min:0',
            'Status'         => 'required|in:Active,Expired,Terminated',
        ]);
        $lease->update($request->only('StartDate','EndDate','SecurityDeposit','Status'));
        return redirect()->route('leases.index')->with('success','Lease updated successfully!');
    }

    public function destroy(Lease $lease)
    {
        $lease->update(['Status'=>'Terminated']);
        return back()->with('success','Lease terminated.');
    }
}