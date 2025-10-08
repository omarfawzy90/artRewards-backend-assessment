<?php

use App\Http\Controllers\CollectionController;
use Illuminate\Support\Facades\Route;

// Route for managing collections
Route::apiResource('collections', CollectionController::class);

// Routes for managing artworks within a collection
Route::post('collections/{collection}/artworks', [CollectionController::class, 'addArtworks']);
Route::delete('collections/{collection}/artworks/{artwork}', [CollectionController::class, 'removeArtwork']);
