<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::all();
        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        return view('todos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Todo::create($request->only(['title', 'description']));
        return redirect()->route('todos.index')->with('success', 'Todo created successfully!');
    }

    public function edit($id)
    {
        $todo = Todo::find($id);
        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $todo = Todo::find($id);
        $todo->update($request->only(['title', 'description']));

        return redirect()->route('todos.index')->with('success', 'Todo updated successfully!');
    }

    public function destroy($id)
    {
        Todo::find($id)->delete();
        return redirect()->route('todos.index')->with('success', 'Todo deleted successfully!');
    }
}
