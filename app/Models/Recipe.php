<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;
 protected $fillable = [ 'name','ingredients','steps','image','type','video'
];

public function favouritedBy()
{
    return $this->belongsToMany(User::class, 'favourites', 'recipe_id', 'user_id');
}



}
