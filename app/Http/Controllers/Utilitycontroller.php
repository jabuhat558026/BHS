<?php
namespace App\Http\Controllers;
use App\Models\{Utility, Room};
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class UtilityController extends Controller
{
    public function index(Request $request)
    {
        $query = Utility::with('room');
        if ($request->filled('type')) $query->where('UtilityType', $request->type);
        if ($request->filled('room')) $query->where('RoomID', $request->room);
        $utilities = $query->orderByDesc('Date')->paginate(15)->withQueryString();
        $rooms = Room::orderBy('RoomNumber')->get();
        $summary = DB::table('view_utility_summary')->get();
        return view('utilities.index', compact('utilities','rooms','summary'));
    }

    public function create()
    {
        $rooms = Room::whereIn('Status',['Occupied'])->orderBy('RoomNumber')->get();
        return view('utilities.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'RoomID'       => 'required|exists:rooms,RoomID',
            'PrevReading'  => 'required|numeric|min:0',
            'CurrReading'  => 'required|numeric|gte:PrevReading',
            'Date'         => 'required|date',
            'BillingPeriod'=> 'required|string|max:50',
            'UtilityType'  => 'required|in:Electricity,Water,Internet',
            'RatePerUnit'  => 'required|numeric|min:0',
        ]);
        // TotalAmount auto-calculated by DB trigger
        Utility::create($request->only('RoomID','PrevReading','CurrReading','Date','BillingPeriod','UtilityType','RatePerUnit'));
        return redirect()->route('utilities.index')->with('success','Utility reading recorded!');
    }

    public function show(Utility $utility)
    {
        $utility->load('room.owner');
        return view('utilities.show', compact('utility'));
    }

    public function edit(Utility $utility)
    {
        $rooms = Room::orderBy('RoomNumber')->get();
        return view('utilities.edit', compact('utility','rooms'));
    }

    public function update(Request $request, Utility $utility)
    {
        $request->validate([
            'PrevReading'  => 'required|numeric|min:0',
            'CurrReading'  => 'required|numeric|gte:PrevReading',
            'Date'         => 'required|date',
            'BillingPeriod'=> 'required|string|max:50',
            'UtilityType'  => 'required|in:Electricity,Water,Internet',
            'RatePerUnit'  => 'required|numeric|min:0',
        ]);
        $utility->update($request->only('PrevReading','CurrReading','Date','BillingPeriod','UtilityType','RatePerUnit'));
        return redirect()->route('utilities.index')->with('success','Utility reading updated!');
    }

    public function destroy(Utility $utility)
    {
        $utility->delete();
        return redirect()->route('utilities.index')->with('success','Utility reading deleted.');
    }
}