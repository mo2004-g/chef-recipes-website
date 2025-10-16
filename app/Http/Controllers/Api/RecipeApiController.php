<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecipeRequest;
use App\Http\Resources\RecipResource;
use App\Models\Recipe;
use Illuminate\Http\Request;
use App\Models\Favourite;


class RecipeApiController extends Controller
{
    public function index()
    {
        $recipes = Recipe::all();
        return response()->json([
            'status' => true,
            'data' => RecipResource::collection($recipes)
        ]);
    }

    
    public function store(RecipeRequest $request)
    {
        $data = $request->validated();

        if ($request->filled('image') && !$request->hasFile('image')) {
            $data['image'] = $request->input('image');
        }

        $recipe = Recipe::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Recipe created successfully!',
            
        ]);
    }

    
    public function show($id)
    {
        $recipe = Recipe::find($id);


        return response()->json([
            'status' => true,
            'data' =>RecipResource::make($recipe)
        ]);
    }

    
    public function update(RecipeRequest $request, $id)
    {
        $recipe = Recipe::find($id);

       

        $recipe->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Recipe updated successfully!',
            
        ]);
    }

    
    public function destroy($id)
    {
        $recipe = Recipe::find($id);

     
        $recipe->delete();

        return response()->json([
            'status' => true,
            'message' => 'Recipe deleted successfully!'
        ]);
    }


    public function CreateFavourite($recipeId)
{
    $user = auth()->user();


    $favourite = Favourite::where('user_id', $user->id)
                          ->where('recipe_id', $recipeId)
                          ->first();

    if ($favourite) {
        $favourite->delete();

        return response()->json([
            'status' => true,
            'message' => 'Removed from favourites'
        ]);
    } else {
        Favourite::create([
            'user_id' => $user->id,
            'recipe_id' => $recipeId,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Added to favourites'
        ]);
    }
}


public function ShowFavourites()
{
    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthorized'
        ]);
    }

    $favourites = Favourite::where('user_id', $user->id)
                           ->whereHas('recipe')
                           ->with('recipe')
                           ->get();


                           $data = RecipResource::collection($favourites->pluck('recipe'));

    return response()->json([
        'status' => true,
        'data' => RecipResource::collection($data)
    ]);
}
}
