<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Books extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'author_id', 'published_year'];

    public function author()
    {
        return $this->belongsTo(Authors::class);
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
