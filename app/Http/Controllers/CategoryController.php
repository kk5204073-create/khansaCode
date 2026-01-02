<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
      public function index()
    {
      $categories = Category::all();
      return view ('backend.category.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
     public function add()
    {
      $categories = Category::all();
      return view ('backend.category.add',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
   
  public function edit($id){

    $categories = Category::findorfail($id);
    return view('backend.category.edit',compact('categories'));
 }
 

public function store(Request $request)
    { 
        $request->validate([
            
            'category' =>'required|string|max:255',
            'subcategory'=>'required|string',
            ]);
    
            $category = new category();
            $category->category=$request->input('category');
              $category->subcategory=$request->input('subcategory');

              $category->save();
              return redirect()->route('category.index');
    }
  public function destroy($id){
        $category = Category::findOrFail($id);
        $category-> delete();
        return redirect()->route('category.index')->with('success', 'category deleted successfully');
    }
        public function update(Request $request, $id){  
            $request-> validate([
                 
            'category' =>'required|string|max:255',
            'subcategory'=>'required|string',
            ]);
            $category = Category:: findOrfail($id);
            $category -> update([
                'category'=> $request-> category,
                'subcategory'=>$request->subcategory, 
            ]);
            return redirect()->route ('category.index');
        }   

}
