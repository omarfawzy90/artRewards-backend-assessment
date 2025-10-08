<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Collection;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        Artist::factory()
            ->has(Collection::factory()
                ->count(1)
                ->has(Artwork::factory()->count(1), 'artworks')
                ->state(fn (array $attributes) => ['title' => 'Famous Paintings']))
            ->create(['name' => 'Vincent van Gogh']);
        
        Artist::factory(10)
            ->has(Collection::factory()->count(rand(2, 5))
                ->has(Artwork::factory()->count(rand(5, 10)), 'artworks'))
            ->create();
    }
}
