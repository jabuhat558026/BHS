<?php
namespace App\Http\Controllers;

use App\Models\{Tenant, Room};
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $query = Tenant::with('room.owner');
        if ($request->filled('status')) $query->where('Status', $request->status);
        if ($request->filled('search')) {
            $query->where(fn($q)=>$q->where('FirstName','like','%'.$request->search.'%')
                ->orWhere('LastName','like','%'.$request->search.'%')
                ->orWhere('ContactNum','like','%'.$request->search.'%'));
        }
        $tenants = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        $rooms = Room::where('Status','Available')->orWhere('Status','Occupied')->orderBy('RoomNumber')->get();
        return view('tenants.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'FirstName'  => 'required|string|max:100',
            'LastName'   => 'required|string|max:100',
            'ContactNum' => 'required|string|max:20',
            'RoomID'     => 'required|exists:rooms,RoomID',
        ]);
        // Trigger will auto-update room status
        Tenant::create($request->only('FirstName','LastName','ContactNum','RoomID'));
        return redirect()->route('tenants.index')->with('success','Tenant added successfully!');
    }

    public function show(Tenant $tenant)
    {
        $tenant->load(['room.owner','lease','payments'=>fn($q)=>$q->latest('Date')]);
        $details = DB::table('view_tenant_details')->where('TenantID', $tenant->TenantID)->first();
        return view('tenants.show', compact('tenant','details'));
    }

    public function edit(Tenant $tenant)
    {
        $rooms = Room::whereIn('Status',['Available','Occupied'])->orderBy('RoomNumber')->get();
        return view('tenants.edit', compact('tenant','rooms'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'FirstName'  => 'required|string|max:100',
            'LastName'   => 'required|string|max:100',
            'ContactNum' => 'required|string|max:20',
            'RoomID'     => 'required|exists:rooms,RoomID',
            'Status'     => 'required|in:Active,Inactive,Moved Out',
        ]);
        $tenant->update($request->only('FirstName','LastName','ContactNum','RoomID','Status'));
        // Trigger after_tenant_update auto-handles Room status
        return redirect()->route('tenants.index')->with('success','Tenant updated successfully!');
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->update(['Status' => 'Moved Out']);
        return redirect()->route('tenants.index')->with('success','Tenant marked as moved out.');
    }
}