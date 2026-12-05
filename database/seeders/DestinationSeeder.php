<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;
use App\Models\Province;
use Illuminate\Support\Str;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            [
                'name' => 'Angkor Wat',
                'province' => 'Siem Reap',
                'description' => "Explore Cambodia's world-famous temple.",
            ],
            [
                'name' => 'Bokor Mountain',
                'province' => 'Kampot',
                'description' => 'Enjoy mountain views and cool weather.',
            ],
            [
                'name' => 'Koh Rong',
                'province' => 'Preah Sihanouk',
                'description' => 'Visit beautiful beaches and clear water.',
            ],
        ];

        foreach ($destinations as $item) {
            $province = Province::where(
                'name',
                $item['province']
            )->first();

            if (!$province) {
                continue;
            }

            Destination::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'province_id' => $province->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image' => null,
                    'latitude' => null,
                    'longitude' => null,
                ]
            );
        }
    }
}
