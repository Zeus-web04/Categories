<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PostTag extends Pivot
{
    use HasFactory;
    // You can add custom logic or attributes here if needed
    public function tags()
{
    return $this->belongsToMany(Tag::class)->using(PostTag::class);
}

}

