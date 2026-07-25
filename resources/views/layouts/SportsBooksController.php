<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SportsBooks;

class SportsBooksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sport = SportsBooks::all();
        return view('admin.sportsbooks.index', compact('sport'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sportsbooks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         // dd('asdasd111=>>>',$request->all());
     $validatedData = $request->validate([
        'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:1004',
        'title' => 'required',
        'description' => 'required',
        'offer' => 'required',
        'review' => 'required',
        'play_now' => 'required',

    ]);

    $logo = time().'logo'.'.'.$request->logo->getClientOriginalExtension();
    $request->logo->move(public_path('flag'), $logo);

    $event = SportsBooks::create([
        'logo' => $logo ?? '',
        'title' => $request->title,
        'description' => $request->description,
        'offer' => $request->offer,
        'review' => $request->review,
        'play_now' => $request->play_now,
        
    ]);

    if($event) {
        return redirect()->route('admin.sportsbooks.index')->with('success', 'Sportsbooks is successfully created.');
    } else {
        return redirect()->back()->with('error', 'Error occurred while creating Sportsbooks.');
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
        $sport = SportsBooks::findOrFail($id);
        return view('admin.sportsbooks.edit', compact('sport'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd('dd--->', $request->all());
        $validatedData = $request->validate([
            'logo' => 'image|mimes:jpeg,png,jpg,gif',
            'title' => 'required',
            'description' => 'required',
            'offer' => 'required',
            'review' => 'required',
            'play_now' => 'required',
        ]);
        
        
        $logo = $request->logo1; // Set default value
        if ($request->hasFile('logo')) {
            $logo = time() . 'logo' . '.' . $request->logo->getClientOriginalExtension();
            $request->logo->move(public_path('flag'), $logo);
        }
        
        $sport = SportsBooks::where("id", $id)->update([
            'logo' => $logo,
            'title' => $request->title,
            'description' => $request->description,
            'offer' => $request->offer,
            'review' => $request->content1,
            'play_now' => $request->content2,
        ]);
        
        if ($sport) {
            return redirect()->route('admin.sportsbooks.index')->with('success', 'Sportsbooks is successfully updated.');
        } else {
            return redirect()->back()->with('error', 'Error occurred while updating Sportsbooks.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sport = SportsBooks::findOrFail($id);
        if($sport){
           $sport->delete();
           return redirect()->route('admin.sportsbooks.index')->with('success', 'sportsbooks is deleted successfully.');
        }
        else{
            return redirect()->back()->with('error', 'Error... in deleting sportsbooks.');
        } 
    }
}
