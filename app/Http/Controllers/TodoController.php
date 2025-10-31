<?php

namespace App\Http\Controllers;

use App\Actions\Todo\CreateTodoAction;
use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::all();

        return view('index', compact('todos'));
    }

    public function view()
    {
        return view('add');
    }

    public function edit($id)
    {
        $todo = Todo::findOrFail($id);

        return view('edit', compact('todo'));
    }

     public function add(Request $request, CreateTodoAction $createTodo): RedirectResponse
    {
        $createTodo->execute($request->only(['title', 'description', 'date', 'is_completed']));

        return redirect()->route('index')->with('success', 'todo created successfully');
    }

    public function delete($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return redirect()->route('index')->with('success', 'Todo deleted successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'is_completed' => 'boolen',
        ]);

        $todo = Todo::findOrFail($id);
        $todo->update($request->all());

        return redirect()->route('index')->with('success', 'Todo updated successfully!');

    }

  
}
