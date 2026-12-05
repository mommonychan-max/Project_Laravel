
@extends('layouts.app')

@section('title', $destination->name . ' | Cambodia Tourism')

@section('content')

@php
    $galleryImages = $destination->images;

    $mainImage = $destination->image;

    if (!$mainImage && $galleryImages->isNotEmpty()) {
        $mainImage = $galleryImages->first()->image_path;
    }

    $getImageUrl = function ($path) {
        if (!$path) {
            return null;
        }

        return str_starts_with($path, 'http')
            ? $path
            : asset('storage/' . $path);
    };
@endphp

<!-- Page Header -->
<section class="bg-blue-950 py-10 text-white">
    <div class="mx-auto max-w-7xl px-6">

        <a href="{{ route('destinations.index') }}"
           class="text-sm text-blue-200 hover:text-white">
            ← All Destinations
        </a>

        <h1 class="mt-4 text-3xl font-bold md:text-4xl">
            {{ $destination->name }}
        </h1>

        <p class="mt-3 text-blue-100">
            {{ $destination->province->name ?? 'Cambodia' }}
        </p>

    </div>
</section>

<!-- Destination Information -->
<section class="mx-auto max-w-7xl px-6 py-12">

    <div class="grid gap-10 lg:grid-cols-2">

        <!-- Left: Images -->
        <div>

            @if($mainImage)

                <img
                    id="mainDestinationImage"
                    src="{{ $getImageUrl($mainImage) }}"
                    alt="{{ $destination->name }}"
                    class="h-80 w-full rounded-2xl object-cover
                           shadow-md md:h-96"
                >

            @else

                <div class="flex h-80 items-center justify-center
                            rounded-2xl bg-blue-100">
                    <span class="text-6xl">🏞️</span>
                </div>

            @endif

            <!-- Gallery Thumbnails -->
            @if($galleryImages->isNotEmpty())

                <div class="mt-4 grid grid-cols-4 gap-3">

                    @foreach($galleryImages->take(4) as $index => $image)

                        <button
                            type="button"
                            class="relative overflow-hidden rounded-xl"
                            onclick="changeMainImage(this.dataset.image)"
                            data-image="{{ $getImageUrl($image->image_path) }}"
                        >

                            <img
                                src="{{ $getImageUrl($image->image_path) }}"
                                alt="Destination photo {{ $index + 1 }}"
                                class="h-20 w-full object-cover md:h-24"
                            >

                            @if($index === 3 && $galleryImages->count() > 4)

                                <div
                                    class="absolute inset-0 flex items-center
                                           justify-center bg-black/60 text-white"
                                >
                                    <span class="text-xl font-bold">
                                        +{{ $galleryImages->count() - 4 }}
                                    </span>
                                </div>

                            @endif

                        </button>

                    @endforeach

                </div>

                <button
                    type="button"
                    onclick="openGallery()"
                    class="mt-4 rounded-lg border border-slate-300
                           px-4 py-2 text-sm font-semibold
                           text-slate-700 hover:bg-slate-100"
                >
                    View All Photos
                </button>

            @endif

        </div>

        <!-- Right: Details -->
        <div>

            @if($destination->category)

                <span class="rounded-full bg-orange-100 px-4 py-2
                             text-sm font-semibold text-orange-700">
                    {{ $destination->category }}
                </span>

            @endif

            <h2 class="mt-5 text-2xl font-bold text-slate-900">
                About This Destination
            </h2>

            <p class="mt-4 leading-7 text-slate-600">
                {{ $destination->full_description
                    ?? $destination->description
                    ?? 'Explore this beautiful destination in Cambodia.' }}
            </p>

            @if($destination->history)

                <h3 class="mt-8 text-xl font-bold text-slate-900">
                    History
                </h3>

                <p class="mt-3 leading-7 text-slate-600">
                    {{ $destination->history }}
                </p>

            @endif

            <!-- Visitor Information -->
            <div class="mt-8 rounded-2xl bg-blue-50 p-6">

                <h3 class="text-xl font-bold text-blue-950">
                    Visitor Information
                </h3>

                @if($destination->address)

                    <p class="mt-4 text-slate-700">
                        <strong>Location:</strong>
                        {{ $destination->address }}
                    </p>

                @endif

                @if($destination->opening_hours)

                    <p class="mt-3 text-slate-700">
                        <strong>Opening Hours:</strong>
                        {{ $destination->opening_hours }}
                    </p>

                @endif

                @if($destination->entrance_fee)

                    <p class="mt-3 text-slate-700">
                        <strong>Entrance Fee:</strong>
                        {{ $destination->entrance_fee }}
                    </p>

                @endif

                <div class="mt-6 flex flex-wrap gap-3">

                    @if($destination->google_maps_url)

                        <a
                            href="{{ $destination->google_maps_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="rounded-lg bg-blue-700 px-5 py-3
                                   font-semibold text-white
                                   hover:bg-blue-800"
                        >
                            Open Google Maps
                        </a>

                    @endif

                    <button
                        type="button"
                        onclick="shareDestination()"
                        class="rounded-lg border border-blue-700
                               px-5 py-3 font-semibold text-blue-700
                               hover:bg-blue-100"
                    >
                        Share
                    </button>

                </div>

            </div>

        </div>

    </div>

    <!-- Map -->
    @if($destination->latitude && $destination->longitude)

        <div class="mt-12">

            <h2 class="mb-5 text-2xl font-bold text-slate-900">
                Find This Place
            </h2>

            <iframe
                src="https://maps.google.com/maps?q={{ $destination->latitude }},{{ $destination->longitude }}&output=embed"
                width="100%"
                height="400"
                style="border:0;"
                allowfullscreen
                loading="lazy"
                class="rounded-2xl"
            ></iframe>

        </div>

    @endif

</section>

<!-- Full Gallery Modal -->
@if($galleryImages->isNotEmpty())

    <div
        id="galleryModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto
               bg-black/95 p-5"
    >

        <div class="mx-auto max-w-6xl">

            <div class="flex items-center justify-between py-4 text-white">

                <h2 class="text-xl font-bold">
                    {{ $destination->name }} - Gallery
                </h2>

                <button
                    type="button"
                    onclick="closeGallery()"
                    class="rounded-lg bg-white/20 px-4 py-2
                           hover:bg-white/30"
                >
                    Close ✕
                </button>

            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

                @foreach($galleryImages as $image)

                    <img
                        src="{{ $getImageUrl($image->image_path) }}"
                        alt="{{ $destination->name }}"
                        class="w-full rounded-xl object-cover"
                    >

                @endforeach

            </div>

        </div>

    </div>

@endif

<!-- JavaScript -->
<script>
    function changeMainImage(imageUrl) {
        const mainImage = document.getElementById('mainDestinationImage');

        if (mainImage) {
            mainImage.src = imageUrl;
        }
    }

    function openGallery() {
        const gallery = document.getElementById('galleryModal');

        if (gallery) {
            gallery.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeGallery() {
        const gallery = document.getElementById('galleryModal');

        if (gallery) {
            gallery.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }

    function shareDestination() {
        const destinationName =
            document.querySelector('h1')?.textContent.trim()
            || 'Cambodia Tourism';

        if (navigator.share) {
            navigator.share({
                title: destinationName,
                url: window.location.href
            }).catch(function (error) {
                console.log('Share cancelled or unavailable:', error);
            });
        } else {
            navigator.clipboard.writeText(window.location.href)
                .then(function () {
                    alert('Destination link copied!');
                })
                .catch(function () {
                    alert('Please copy this page URL manually.');
                });
        }
    }
</script>

@endsection
