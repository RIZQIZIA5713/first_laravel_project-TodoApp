<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\TodoList;
// use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->query('q'); // cari berdasarkan parameter ?q=...
        $todo = TodoList::leftJoin('todo_categories', 'todo_lists.category_id','=', 'todo_categories.id')
                ->where('todo_lists.user_id', Auth::user()->id)
                ->where('todo', 'like', '%' . $query . '%')
                ->where('category_id', $request->category_id)
                ->select('todo_lists.*', 'todo_categories.name as category_name')
                ->get();

        return response()->json($todo);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        TodoList::create([
            'todo' => $request->todo,
            'keterangan' => $request->keterangan,
            'done' => false,
            'category_id' => $request->category_id,
            'user_id'=> Auth::user()->id,
        ]);

        return redirect()->route('todos', ['id'=>$request->category_id]);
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $todo = TodoList::findOrFail($id);

        // dd($request->all());
        $todo->update([
            'todo' => $request->todo,
            'keterangan' => $request->keterangan,
            'done' => false,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('todos', ['id'=>$request->category_id]);
    }

    public function check(string $id) {
        $todo = TodoList::findOrFail($id);

        $todo->update([
            'done' => !$todo->done,
        ]);

        return response()->json($todo);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        // dd($request->category_id);

        $todo = TodoList::findOrFail($id);
        $todo->delete();

        return redirect()->route('todos', ['id'=>$request->category_id]);
    }
}
