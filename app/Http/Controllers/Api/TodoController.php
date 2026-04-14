<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // GET /api/todos
    public function index()
    {
        return response()->json(Todo::all());
    }

    // POST /api/todos
    public function store(Request $request)
    {
        $todo = Todo::create($request->all());
        return response()->json($todo, 201);
    }

    // GET /api/todos/{id}
    public function show($id)
    {
        $todo = Todo::findOrFail($id);
        return response()->json($todo);
    }

    // PUT /api/todos/{id}
    public function update(Request $request, $id)
    {
        $todo = Todo::findOrFail($id);
        $todo->update($request->all());

        return response()->json($todo);
    }

    // DELETE /api/todos/{id}
    public function destroy($id)
    {
        Todo::destroy($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}