<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use Illuminate\Support\Str;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = [
            'Banteay Meanchey',
            'Battambang',
            'Kampong Cham',
            'Kampong Chhnang',
            'Kampong Speu',
            'Kampong Thom',
            'Kampot',
            'Kandal',
            'Kep',
            'Koh Kong',
            'Kratie',
            'Mondulkiri',
            'Oddar Meanchey',
            'Pailin',
            'Preah Sihanouk',
            'Preah Vihear',
            'Prey Veng',
            'Pursat',
            'Ratanakiri',
            'Siem Reap',
            'Stung Treng',
            'Svay Rieng',
            'Takeo',
            'Tboung Khmum',
            'Phnom Penh',
        ];

        foreach ($provinces as $name) {
            $description = 'Explore tourist attractions and destinations in '
                . $name . ', Cambodia.';

            $image = null;

            if ($name === 'Kampot') {
                $description = 'Relax beside the river and mountains.';
                $image = 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=800&q=80';
            }

            if ($name === 'Koh Kong') {
                $description = 'Discover beautiful beaches and islands.';
                $image = 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80';
            }

            if ($name === 'Mondulkiri') {
                $description = 'Enjoy forests, waterfalls, and fresh air.';
                $image = 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=800&q=80';
            }

            Province::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'image' => $image,
                ]
            );
        }
    }
}
