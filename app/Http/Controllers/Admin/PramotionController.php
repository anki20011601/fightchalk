<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pramotion;
class PramotionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pramotion = Pramotion::all();
        return view('admin.pramotion.index', compact('pramotion'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pramotion.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:500',
            // 'details' => 'required|max:500',
        ]);
        $pramotion = Pramotion::create($validatedData);
        if($pramotion){
           return redirect()->route('admin.pramotion.index')->with('success', 'Pramotion is successfully cretaed.');
        }
        else{
            return redirect()->back()->with('error', 'Error... in creating Pramotion.');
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
        $pramotion = Pramotion::findOrFail($id);
        return view('admin.pramotion.edit', compact('pramotion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
      
        $validatedData = $request->validate([
            'title' => 'required|max:500',
            // 'details' => 'required|max:500'
        ]);
       $pramotions = Pramotion::whereId($id)->update($validatedData);
       if($pramotions) {
        return redirect()->route('admin.pramotion.index')->with('success', 'Pramotion is updated successfully.');
         }
        else{
            return redirect()->back()->with('error', 'Error... in Updating Pramotion.');
        } 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pramotion = Pramotion::findOrFail($id);
        if($pramotion){
           $pramotion->delete();
           return redirect()->route('admin.pramotion.index')->with('success', 'Pramotion is deleted successfully.');
        }
        else{
            return redirect()->back()->with('error', 'Error... in deleting Pramotion.');
        } 
    }
}


// public function index()
// {
//     $tasks = Task::all();
//     return view('tasks.index', compact('tasks'));
// }

// public function create()
// {
//     return view('tasks.create');
// }
// public function store(Request $request)
// {
//     // Validation and task creation logic
// }
// public function show(Task $task)
// {
//     return view('tasks.show', compact('task'));
// }
// public function edit(Task $task)
// {
//     return view('tasks.edit', compact('task'));
// }
// public function update(Request $request, Task $task)
// {
//     // Validation and task update logic
// }
// public function destroy(Task $task)
// {
//     $task->delete();
//     return redirect()->route('tasks.index');
// }