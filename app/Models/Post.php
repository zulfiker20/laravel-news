<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $guarded = [];
    //    user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    //    category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    //    subcategory
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }
}
