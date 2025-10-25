<?php

namespace App\Models;

use app\Models\User;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'name',
        'titel',
        'body',
        'image',
    ];
    public function category() {
        return $this->belongsTo(Category::class); 
    }

}
