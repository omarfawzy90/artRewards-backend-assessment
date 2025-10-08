<?php

namespace Database\Seeders;

use App\Models\Artist;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CollectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $artist = Artist::where('name', 'Vincent van Gogh')->first();

        if ($artist) {
            $artist->collections()->create([
                'title' => 'Famous Paintings',
                'description' => 'A collection of some of the most famous paintings by Vincent van Gogh.',
                'cover_image_url' => 'https://picsum.photos/seed/picsum/200/300',
            ]);
        }
    }
}
