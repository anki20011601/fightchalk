<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $event = Event::all();
        return view('admin.event.index', compact('event'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.event.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:500',
            'pramotion' => 'required',
            // 'details' => 'required|max:500',
        ]);
        $event = Event::create($validatedData);
        if($event){
           return redirect()->route('admin.event.index')->with('success', 'Event is successfully cretaed.');
        }
        else{
            return redirect()->back()->with('error', 'Error... in creating event.');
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
        $event = Event::findOrFail($id);
        return view('admin.event.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:500',
            'pramotion' => 'required',
            // 'details' => 'required|max:500'
        ]);
       $events = Event::whereId($id)->update($validatedData);
       if($events) {
        return redirect()->route('admin.event.index')->with('success', 'event is updated successfully.');
         }
        else{
            return redirect()->back()->with('error', 'Error... in Updating event.');
        } 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::findOrFail($id);
        if($event){
           $event->delete();
           return redirect()->route('admin.event.index')->with('success', 'event is deleted successfully.');
        }
        else{
            return redirect()->back()->with('error', 'Error... in deleting event.');
        } 
    }
}
