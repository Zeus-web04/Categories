<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PostTag;  // Import Post model
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tag extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug'];

    public function posts()
    {
        return $this->belongsToMany(related: PostTag::class);
    }
}
