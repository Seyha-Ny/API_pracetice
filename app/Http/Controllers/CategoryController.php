<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function index()
    {
        // Raw SQL
        // $categories = DB::select("SELECT * FROM categories");
        // return view("categories.list", compact('categories'));

        // qury builder
        // $categories = DB::table("categories")->get();
        // return view("categories.list", compact('categories'));

        // Eloquent ORM - guard against DB connection errors so page can render
        try {
            $categories = Category::all();
        } catch (\Exception $e) {
            $categories = collect();
        }

        return view("categories.list", compact('categories'));
    }
    public function create()
    {
        return view('categories.create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = Category::create($data);

        return redirect('/categories');
    }

    public function edit($id)
    {
        $category = Category::find($id);
        // dd($category);
        return view('categories.edit', compact('category'));
    }

    public function update($id)
    {
        $user = Category::find($id);
        $user->update([
            'name' => request()->name,
            'description' => request()->description,
        ]);
        // dd(request()->all());
        return redirect('/categories');
    }

    public function destroy($id)
    {
        // return $id;
        Category::find($id)->delete();
        return redirect('/categories');
    }
}





