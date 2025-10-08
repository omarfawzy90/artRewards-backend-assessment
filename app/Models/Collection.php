<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Collection extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'description', 'cover_image_url', 'artist_id'];
    
    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function artworks()
    {
        return $this->belongsToMany(Artwork::class, 'artwork_collection');
    }

    public function getCoverImageUrlAttribute($value)
    {
        return $value ? Storage::url($value) : null;
    }
}
