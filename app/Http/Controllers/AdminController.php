<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeRequest;
use App\Models\Recipe;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recipes=Recipe::all();

        return view('admin.index' , compact('recipes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(RecipeRequest $request)
{
    $data = $request->validated();


    
    if ($request->filled('image') && !$request->hasFile('image')) {
        $data['image'] = $request->input('image');
    }

    Recipe::create($data);

    
    return redirect()->route('Admin.index')->with('success', ' Recipe created successfully!');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $recipe=Recipe::find($id);
        return view('admin.show' , compact('recipe'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
           $recipe = Recipe::find($id);
        return view('admin.edit' , compact('recipe'));
        
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(RecipeRequest $request, string $id)
{
    
    $recipe = Recipe::find($id);

    
    $recipe->name = $request->name;
    $recipe->type = $request->type;
    $recipe->ingredients = $request->ingredients;
    $recipe->steps = $request->steps;
    $recipe->video = $request->video;

    
    if ($request->image) {
        $recipe->image = $request->image;
    }

    
    $recipe->save();

    
    return redirect()->route('Admin.index')->with('success', 'Recipe updated successfully!');
    
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $recipe = Recipe::find($id);

    
    $recipe->delete();

    
    return redirect()->route('Admin.index')->with('delete', ' Recipe deleted successfully!');
    }

    
}
