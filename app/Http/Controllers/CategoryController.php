<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function index()
    {
        $categories = Category::all();

        // dd($categories);

        return view('category.index', ['categories' => $categories]);
        // return view('category.index');
    }

    public function manage(Category $category)
    {
        return view('category.manage', compact('category'));
    }
    
    public function store(Request $request){
        // dd($request);
        $validatedData = $request->validate([
            'name' => 'required',
        ]);

        $category = Category::create($validatedData);

        return redirect()->route('category.index')->with('success', 'Category created successfully!');
    }
    
    public function update(Request $request){

        $category = Category::findOrFail($request->id);

        $validatedData = $request->validate([
            'name' => 'required',
        ]);

        try {
            // $category = Category::where('id', $category->id)->update($validatedData);
            $category->update($validatedData);
            return redirect()->route('category.index')->with('success', 'Category edited successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred: ' . $e->getMessage());
        }

    }
    
    public function delete(Category $category)
    {
        // dd($category->id);
        try {
            $category->delete(); //softdelete
            // $category->users()->delete(); // This soft-deletes users

            return redirect()->route('category.index')->with('success', 'Category deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
