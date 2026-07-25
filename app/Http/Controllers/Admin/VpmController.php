<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VpmReview;

class VpmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vpm = VpmReview::all();
        return view('admin.VpmReview.index', compact('vpm'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.vpmreview.create');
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
        'content1' => 'required',
        'content2' => 'required',

    ]);

    $logo = time().'logo'.'.'.$request->logo->getClientOriginalExtension();
    $request->logo->move(public_path('flag'), $logo);

    $event = VpmReview::create([
        'logo' => $logo ?? '',
        'title' => $request->title,
        'description' => $request->description,
        'offer' => $request->offer,
        'content1' => $request->content1,
        'content2' => $request->content2,
        
    ]);

    if($event) {
        return redirect()->route('admin.vpmreview.index')->with('success', 'VPM is successfully created.');
    } else {
        return redirect()->back()->with('error', 'Error occurred while creating VPM.');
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
        $vpm = VpmReview::findOrFail($id);
        return view('admin.vpmreview.edit', compact('vpm'));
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
            'content1' => 'required',
            'content2' => 'required',
        ]);
        
        
        $logo = $request->logo1; // Set default value
        if ($request->hasFile('logo')) {
            $logo = time() . 'logo' . '.' . $request->logo->getClientOriginalExtension();
            $request->logo->move(public_path('flag'), $logo);
        }
        
        $vpm = VpmReview::where("id", $id)->update([
            'logo' => $logo,
            'title' => $request->title,
            'description' => $request->description,
            'offer' => $request->offer,
            'content1' => $request->content1,
            'content2' => $request->content2,
        ]);
        
        if ($vpm) {
            return redirect()->route('admin.vpmreview.index')->with('success', 'VPM is successfully updated.');
        } else {
            return redirect()->back()->with('error', 'Error occurred while updating VPM.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vpm = VpmReview::findOrFail($id);
        if($vpm){
           $vpm->delete();
           return redirect()->route('admin.vpmreview.index')->with('success', 'VPM is deleted successfully.');
        }
        else{
            return redirect()->back()->with('error', 'Error... in deleting VPM.');
        } 
    }
}
