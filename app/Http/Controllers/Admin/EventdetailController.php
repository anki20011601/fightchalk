<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventDetails;

class EventdetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $event_detail = EventDetails::all();
        return view('admin.eventdetail.index', compact('event_detail'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.eventdetail.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd('asdasd111=>>>',$request->all());
        $validatedData = $request->validate([
            'event_weight' => 'required',
            'event_id' => 'required',
            'event_type' => 'required',
            'playerone_name' => 'required',
            'playerone_flag' => 'required|image|mimes:jpeg,png,jpg,gif|max:204',
            'playerone_odds' => 'required',
            'playerone_points' => 'required',
            'playertwo_name' => 'required',
            'playertwo_flag' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'playertwo_odds' => 'required',
            'playertwo_points' => 'required',
        ]);
    
        $playerone_flag = time().'p1'.'.'.$request->playerone_flag->getClientOriginalExtension();
        $request->playerone_flag->move(public_path('flag'), $playerone_flag);
    
        $playertwo_flag = time().'p2'.'.'.$request->playertwo_flag->getClientOriginalExtension();
        $request->playertwo_flag->move(public_path('flag'), $playertwo_flag);
    
        $event = EventDetails::create([
            'event_weight' => $request->event_weight,
            'event_id' => $request->event_id,
            'event_type' => $request->event_type,
            'playerone_name' => $request->playerone_name,
            'playerone_flag' => $playerone_flag,
            'playerone_odds' => $request->playerone_odds,
            'playerone_points' => $request->playerone_points,
            'playertwo_name' => $request->playertwo_name,
            'playertwo_flag' => $playertwo_flag,
            'playertwo_odds' => $request->playertwo_odds,
            'playertwo_points' => $request->playertwo_points,
        ]);
    
        if($event) {
            return redirect()->route('admin.event_detail.index')->with('success', 'Event is successfully created.');
        } else {
            return redirect()->back()->with('error', 'Error occurred while creating event.');
        }
    
    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $event_detail = EventDetails::findOrFail($id);
        return view('admin.eventdetail.edit', compact('event_detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($id, $request->all());
      
        $validatedData = $request->validate([
            'event_weight' => 'required',
            'event_id' => 'required',
            'event_type' => 'required',
            'playerone_name' => 'required',
            // 'playerone_flag' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'playerone_odds' => 'required',
            'playerone_points' => 'required',
            'playertwo_name' => 'required',
            // 'playertwo_flag' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'playertwo_odds' => 'required',
            'playertwo_points' => 'required',
        ]);
        
        $playerone_flag = $request->playerone_flag1; // Set default value
        if ($request->hasFile('playerone_flag')) {
            $playerone_flag = time() . 'p11' . '.' . $request->playerone_flag->getClientOriginalExtension();
            $request->playerone_flag->move(public_path('flag'), $playerone_flag);
        }
        
        $playertwo_flag = $request->playertwo_flag1; // Set default value
        if ($request->hasFile('playertwo_flag')) {
            $playertwo_flag = time() . 'p22' . '.' . $request->playertwo_flag->getClientOriginalExtension();
            $request->playertwo_flag->move(public_path('flag'), $playertwo_flag);
        }
        
        $event = EventDetails::where("id", $id)->update([
            'event_weight' => $request->event_weight,
            'event_id' => $request->event_id,
            'event_type' => $request->event_type,
            'playerone_name' => $request->playerone_name,
            'playerone_flag' => $playerone_flag,
            'playerone_odds' => $request->playerone_odds,
            'playerone_points' => $request->playerone_points,
            'playertwo_name' => $request->playertwo_name,
            'playertwo_flag' => $playertwo_flag,
            'playertwo_odds' => $request->playertwo_odds,
            'playertwo_points' => $request->playertwo_points,
        ]);
        
        if ($event) {
            return redirect()->route('admin.event_detail.index')->with('success', 'Event is successfully updated.');
        } else {
            return redirect()->back()->with('error', 'Error occurred while updating event.');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // dd('asdasd', $id);
        $event = EventDetails::findOrFail($id);
        if($event){
           $event->delete();
           return redirect()->route('admin.event_detail.index')->with('success', 'event details is deleted successfully.');
        }
        else{
            return redirect()->back()->with('error', 'Error... in deleting event detail.');
        } 
    }
}
