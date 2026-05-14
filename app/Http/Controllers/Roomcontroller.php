<?php
namespace App\Http\Controllers;

use App\Models\{Room, Owner};
use Illuminate\Http\Request;


class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with(['owner','activeTenants']);
        if ($request->filled('status')) $query->where('Status', $request->status);
        if ($request->filled('type'))   $query->where('RoomType', $request->type);
        if ($request->filled('search')) $query->where('RoomNumber','like','%'.$request->search.'%');
        $rooms = $query->orderBy('RoomNumber')->paginate(12)->withQueryString();
        $owners = Owner::all();
        return view('rooms.index', compact('rooms','owners'));
    }

    public function create()
    {
        $owners = Owner::all();
        return view('rooms.create', compact('owners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'RoomNumber'  => 'required|unique:rooms,RoomNumber',
            'RoomType'    => 'required|in:Single,Double',
            'MonthlyRate' => 'required|numeric|min:0',
            'OwnerID'     => 'required|exists:owners,OwnerID',
        ]);
        Room::create($request->only('RoomNumber','RoomType','MonthlyRate','Status','OwnerID'));
        return redirect()->route('rooms.index')->with('success','Room added successfully!');
    }

    public function show(Room $room)
    {
        $room->load(['owner','tenants.lease','tenants.payments','utilities'=>fn($q)=>$q->latest('Date')->limit(6),'expenses'=>fn($q)=>$q->latest('ExpenseDate')->limit(5)]);
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $owners = Owner::all();
        return view('rooms.edit', compact('room','owners'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'RoomNumber'  => 'required|unique:rooms,RoomNumber,'.$room->RoomID.',RoomID',
            'RoomType'    => 'required|in:Single,Double',
            'MonthlyRate' => 'required|numeric|min:0',
            'OwnerID'     => 'required|exists:owners,OwnerID',
        ]);
        $room->update($request->only('RoomNumber','RoomType','MonthlyRate','Status','OwnerID'));
        return redirect()->route('rooms.index')->with('success','Room updated successfully!');
    }

    public function destroy(Room $room)
    {
        if ($room->activeTenants()->count() > 0) {
            return back()->with('error','Cannot delete room with active tenants.');
        }
        $room->delete();
        return redirect()->route('rooms.index')->with('success','Room deleted.');
    }
}