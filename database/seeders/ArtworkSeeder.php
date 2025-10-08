<?php

namespace Database\Seeders;

use App\Models\Artwork;
use App\Models\Collection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArtworkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $collection = Collection::where('title', 'Famous Paintings')->first();

        if ($collection) {
            $collection->artworks()->create([
                'title' => 'The Starry Night',
                'category' => 'Post-Impressionism',
                'price' => 100,
                'image_path' => 'https://picsum.photos/seed/picsum/200/300',
            ]);
        }
    }
}
