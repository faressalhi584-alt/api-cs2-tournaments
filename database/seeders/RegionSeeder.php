<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Europe', 'slug' => 'europe'],
            ['name' => 'North America', 'slug' => 'north-america'],
            ['name' => 'South America', 'slug' => 'south-america'],
            ['name' => 'Asia-Pacific', 'slug' => 'asia-pacific'],
            ['name' => 'Middle East and North Africa', 'slug' => 'mena'],
        ] as $region) {
            Region::query()->create($region);
        }
    }
}
