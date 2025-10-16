<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Favourite;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
     $recipes=Recipe::all();
    return view('index' , compact('recipes'));

    }


    public function show($id){

        $recipe = Recipe::find($id);

       

        return view('show',compact('recipe'));
    }


public function store($recipeId)
{
    $user = auth()->user();

    if (! $user) {
        return response()->json(['message' => 'Unauthorized']);
    }

    $favourite = Favourite::where('user_id', $user->id)
                          ->where('recipe_id', $recipeId)
                          ->first();

    if ($favourite) {
        $favourite->delete();
        return response()->json(['message' => 'Removed from favourites']);
    } else {
        Favourite::create([
            'user_id' => $user->id,
            'recipe_id' => $recipeId,
        ]);
        return response()->json(['message' => 'Added to favourites']);
    }
}



public function showFavourites()
    {
        $user = auth()->user();

     
        
         $favourites = Favourite::where('user_id', $user->id)
                           ->whereHas('recipe') 
                           ->with('recipe')
                           ->get();

        return view('favourites', compact('favourites'));
    }
  


   




 
}
