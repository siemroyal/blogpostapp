<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(){
        /*
            1. Eloquent ORM
            2. Query Builder
        */
        //1. Eloquent ORM
        //syntax: Model::method() ex. Category::all();
        $categories = Category::all(); //SELECT * FROM categories
        //2. Query builder
        //Raw SQL
        //$categories = DB::select("SELECT * FROM categories");
        // dd($categories);
        return view("backend.categories.index")
        ->with("categories", $categories);

    }

    public function create(){
        return view("backend.categories.create");
    }

    public function store(Request $request){
        //validation
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:100',
        ]);
        //store data
        $category = new Category();
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $category->description = $request->description;
        $category->save();
        //redirect
        return redirect()->route("categories.index")
        ->with("success", "Category created successfully");
    }
    public function show(Category $category){
        //$category = Category::find($id);
        return view("backend.categories.show",compact("category"));
    }
    public function edit($id){
        $category = Category::find($id);
        return view("backend.categories.edit",compact("category"));
    }
    public function update(Request $request, Category $category){
        //validation
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:100',
        ]);
        //update data
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $category->description = $request->description;
        $category->update();
        //redirect
        return redirect()->route("categories.index")
        ->with("success", "Category updated successfully");
    }

    public function destroy(Category $category){
        if(!$category){
            return redirect()->back()->with("error","category not found");
        }
        $category->delete();
        return redirect()->route("categories.index")
        ->with("success", "Category deleted successfully");
    }
}
