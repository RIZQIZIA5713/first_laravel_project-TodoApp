<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\TodoCategory;
// use Illuminate\Container\Attributes\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoCategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->query('q'); // cari berdasarkan parameter ?q=...
        $todo_categories = TodoCategory::where('name', 'like', '%' . $query . '%')
        ->where('user_id', Auth::user()->id)
        ->get();
        return response()->json($todo_categories);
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
        TodoCategory::create([
            'name' => $request->name,
            'user_id' => Auth::user()->id,
        ]);

        return redirect()->route('home');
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
        $todo_categories = TodoCategory::findOrFail($id);

        // dd($request->all());
        $todo_categories->update([
            'name' => $request->name,
        ]);

        return redirect()->route('home');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $todo_categories = TodoCategory::findOrFail($id);
        $todo_categories->delete();

        return redirect()->route('home');
    }
}
