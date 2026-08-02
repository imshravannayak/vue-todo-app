<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // Get all todos
    public function index()
    {
        return response()->json(
            Todo::latest()->get()
        );
    }

    // Create todo
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $todo = Todo::create([
            'title' => $request->title
        ]);

        return response()->json($todo, 201);
    }

    // Update todo
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $todo = Todo::findOrFail($id);

        $todo->update([
            'title' => $request->title
        ]);

        return response()->json($todo);
    }

    // Delete todo
    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);

        $todo->delete();

        return response()->json([
            'message' => 'Todo deleted successfully'
        ]);
    }
}