<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCollectionRequest;
use App\Http\Requests\UpdateCollectionRequest;
use App\Http\Resources\CollectionDetailResource;
use App\Http\Resources\CollectionResource;
use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CollectionController extends Controller
{
    // list all collections with pagination, search, and sort functionality.
    public function index(Request $request)
    {
        $query = Collection::query()->withCount('artworks');

        // Search //
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort //
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'title-asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title-desc':
                $query->orderBy('title', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'most-artworks':
                $query->orderBy('artworks_count', 'desc');
                break;
            case 'least-artworks':
                $query->orderBy('artworks_count', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $collections = $query->with('artworks')->paginate(6);

        return CollectionResource::collection($collections);
    }

    // create a new collection
    public function store(StoreCollectionRequest $request)
    {
        $validated = $request->validated();

        $path = $request->file('cover_image_url')->store('covers', 'public');

        $artist = Artist::inRandomOrder()->first();

        $collection = $artist->collections()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'cover_image_url' => $path,
        ]);

        return new CollectionResource($collection);
    }

    // show a specific collection with its artworks, including search and sort functionality for artworks.
    public function show(Request $request, Collection $collection)
    {
        $artworkQuery = $collection->artworks();

        if ($search = $request->input('artwork_search')) {
            $artworkQuery->where('title', 'like', "%{$search}%");
        }

        $sort = $request->input('artwork_sort', 'newest');
        switch ($sort) {
            case 'title-asc':
                $artworkQuery->orderBy('title', 'asc');
                break;
            case 'title-desc':
                $artworkQuery->orderBy('title', 'desc');
                break;
            case 'oldest':
                $artworkQuery->orderBy('created_at', 'asc');
                break;
            case 'newest':
            default:
                $artworkQuery->orderBy('created_at', 'desc');
                break;
        }

        $artworks = $artworkQuery->paginate(6);
        $collection->setRelation('artworks', $artworks);

        return new CollectionDetailResource($collection);
    }

   // update a collection
    public function update(UpdateCollectionRequest $request, Collection $collection)
    {
        $validated = $request->validated();

        $collection->fill($validated);

        if ($request->hasFile('cover_image_url')) {
            if ($collection->cover_image_url) {
                Storage::disk('public')->delete($collection->getRawOriginal('cover_image_url'));
            }
            $path = $request->file('cover_image_url')->store('covers', 'public');
            $collection->cover_image_url = $path;
        }

        $collection->save();

        return new CollectionResource($collection->load('artworks'));
    }

  // delete a collection and its associated cover image and detach artworks.
    public function destroy(Collection $collection)
    {
        if ($collection->cover_image_url) {
            Storage::disk('public')->delete($collection->getRawOriginal('cover_image_url'));
        }

        $collection->artworks()->detach(); 
        $collection->delete();

        return response()->json(["message"=>'Collection deleted successfully'],200);
    }


    
     // Add artworks to a specific collection.
     
    public function addArtworks(Request $request, Collection $collection)
    {
        $request->validate([
            'artwork_ids' => 'required|array',
            'artwork_ids.*' => 'exists:artworks,id',
        ]);

        $collection->artworks()->syncWithoutDetaching($request->artwork_ids);

        return response()->json(['message' => 'Artworks added successfully.'])->setStatusCode(200);
    }

  
    
     // Remove an artwork from a specific collection.
     
    public function removeArtwork(Collection $collection, Artwork $artwork)
    {
        $detached = $collection->artworks()->detach($artwork->id);

        if ($detached) {
            return response()->json(['message' => 'Artwork removed successfully.']);
        }

        return response()->json(['message' => 'Artwork was not in the collection.'], 404);
    }
}
