<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todos;

class TodosController extends Controller
{
    public function viewTodo() {
        $todos = Todos::all();
        return view('todolist', compact('todos'));
    }
    public function storeTodo(Request $request) {
        $todo = $request->input('todo');
        Todos::create(['todo_name' => $todo]);
        return redirect()->back()->with('success', 'Todo added successfully');
    }
    public function editTodo($id) {
        $todo = Todos::find($id);
        return view('edittodos', compact('todo'));
    }
    public function updateTodo(Request $request, $id) {
        $todo = Todos::find($id);
        $todo->todo_name = $request->input('todo');
        $todo->save();
        return redirect("/todo-list")->with('success', 'Todo updated successfully');
    }
    public function deleteTodo($id) {
        $todo = Todos::find($id);
        $todo->delete();
        return redirect("/todo-list")->with('success', 'Todo deleted successfully');
    }
}
