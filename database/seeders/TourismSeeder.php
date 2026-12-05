<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use App\Models\Destination;

class TourismSeeder extends Seeder
{
    public function run(): void
    {
        // Phnom Penh
        $phnomPenh = Province::firstOrCreate(
            ['name' => 'Phnom Penh'],
            [
                'description' => 'Explore the capital city of Cambodia, known for its history, culture, and modern lifestyle.',
                'image' => null,
            ]
        );

        // Siem Reap
        $siemReap = Province::firstOrCreate(
            ['name' => 'Siem Reap'],
            [
                'description' => 'Discover ancient temples, traditional culture, and the famous Angkor archaeological area.',
                'image' => null,
            ]
        );

        // Kampot
        $kampot = Province::firstOrCreate(
            ['name' => 'Kampot'],
            [
                'description' => 'Enjoy peaceful riverside views, mountains, and beautiful natural attractions.',
                'image' => null,
            ]
        );

        // Battambang
        $battambang = Province::firstOrCreate(
            ['name' => 'Battambang'],
            [
                'description' => 'Discover Cambodian countryside, historic buildings, and local culture.',
                'image' => null,
            ]
        );

        // Phnom Penh destinations
        Destination::firstOrCreate(
            ['slug' => 'royal-palace-phnom-penh'],
            [
                'province_id' => $phnomPenh->id,
                'name' => 'Royal Palace',
                'description' => 'A beautiful royal residence in the heart of Phnom Penh.',
                'category' => 'Historical',
                'image' => null,
            ]
        );

        Destination::firstOrCreate(
            ['slug' => 'independence-monument'],
            [
                'province_id' => $phnomPenh->id,
                'name' => 'Independence Monument',
                'description' => 'A famous monument built to celebrate Cambodia’s independence.',
                'category' => 'Landmark',
                'image' => null,
            ]
        );

        // Siem Reap destinations
        Destination::firstOrCreate(
            ['slug' => 'angkor-wat'],
            [
                'province_id' => $siemReap->id,
                'name' => 'Angkor Wat',
                'description' => 'The world-famous temple complex and one of Cambodia’s most important landmarks.',
                'category' => 'Temple',
                'image' => null,
            ]
        );

        Destination::firstOrCreate(
            ['slug' => 'bayon-temple'],
            [
                'province_id' => $siemReap->id,
                'name' => 'Bayon Temple',
                'description' => 'A historic temple famous for its large stone faces.',
                'category' => 'Temple',
                'image' => null,
            ]
        );

        // Kampot destinations
        Destination::firstOrCreate(
            ['slug' => 'bokor-national-park'],
            [
                'province_id' => $kampot->id,
                'name' => 'Bokor National Park',
                'description' => 'A mountain destination with cool weather and scenic views.',
                'category' => 'Nature',
                'image' => null,
            ]
        );

        // Battambang destinations
        Destination::firstOrCreate(
            ['slug' => 'battambang-bamboo-train'],
            [
                'province_id' => $battambang->id,
                'name' => 'Bamboo Train',
                'description' => 'A popular local experience through the Cambodian countryside.',
                'category' => 'Experience',
                'image' => null,
            ]
        );
    }
}
