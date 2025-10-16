<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PostTag;  // Import Post model

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    public function posts()
    {
        return $this->hasMany(PostTag::class);
    }
}
