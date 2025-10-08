<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artwork extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'image', 'price', 'category', 'artist_id'];

    public function collections()
    {
        return $this->belongsToMany(Collection::class, 'artwork_collection', 'artwork_id', 'collection_id');
    }
}
