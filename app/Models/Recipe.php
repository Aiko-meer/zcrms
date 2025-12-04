<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
       'name',
       'description',
       'cooking_time',
       'difficulty',
       'instructions',
       'image',
       'type',
       'tribe',
    ];

        public function ingredients()
    {
        return $this->hasMany(Ingredient::class);
    }
    public function comments()
{
    return $this->hasMany(Comment::class);
}
}
