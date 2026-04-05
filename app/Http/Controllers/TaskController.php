<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::with(['category', 'user'])->get();

        return view('cms.tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('cms.tasks.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    $validator = Validator($request->all(), [
        'title' => 'required|string|min:3|max:100',
        'description' => 'nullable|string|max:255',
        'status' => 'required|in:pending,completed',
        'category_id' => 'required|exists:categories,id',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'icon' => 'error',
            'title' => $validator->getMessageBag()->first()
        ], 400);
    } else {

        $task = new Task();
        $task->title = $request->get('title');
        $task->description = $request->get('description');
        $task->status = $request->get('status');
        $task->category_id = $request->get('category_id');
        $task->user_id = 1;


        $isSaved = $task->save();

        return response()->json([
            'icon' => 'success',
            'title' => 'Created successfully'
        ], 200);
    }

        return redirect()->route('tasks.index')->with('success', 'Task Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return view('cms.tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        $categories = Category::all();

        return view('cms.tasks.edit', compact('task', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {

        $request->validate([
            'title' => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);


        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {

        $task->delete();

        return response()->json(['status' => true]);
    }


    public function trashed()
    {
        $tasks = Task::onlyTrashed()->get();

        return view('cms.tasks.trashed', compact('tasks'));
    }


public function restore($id)
{
    Task::withTrashed()->findOrFail($id)->restore();

    return response()->json([
        'icon' => 'success',
        'title' => 'Task Restored Successfully'
    ]);
}


public function forceDelete($id)
{
    Task::withTrashed()->findOrFail($id)->forceDelete();

    return response()->json([
        'icon' => 'success',
        'title' => 'Task Deleted Permanently'
    ]);
}
}
