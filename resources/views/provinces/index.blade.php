@extends('layouts.app')

@section('title', 'Explore Provinces - Cambodia Tourism')

@section('content')

<div class="min-h-screen bg-gray-50">

    <!-- Page Header -->
    <section class="bg-blue-950 py-16 text-center text-white">
        <div class="mx-auto max-w-7xl px-6">
            <p class="text-sm font-semibold uppercase tracking-wider text-orange-400">
                Explore Cambodia's Provinces
            </p>

            <h1 class="mt-3 text-4xl font-bold">
                Discover beautiful places and unique experiences
                across Cambodia.
            </h1>

            <p class="mx-auto mt-4 max-w-2xl text-blue-100">
                Discover temples, beaches, mountains, and beautiful places
                throughout Cambodia.
            </p>
        </div>
    </section>

    <!-- Provinces Section -->
    <section class="mx-auto max-w-7xl px-6 py-16">

        <div class="mb-10">
            <h2 class="text-3xl font-bold text-gray-800">
                All Provinces
            </h2>

            <p class="mt-2 text-gray-500">
                Choose a province to explore its destinations.
            </p>
        </div>

        @if($provinces->count() > 0)

            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">

                @foreach($provinces as $province)

                    @php
                        $fallbackImage = 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=800&q=80';
                        $cleanPath = $province->image
                            ? ltrim(preg_replace('#^(storage/|public/)#i', '', str_replace('\\', '/', $province->image)), '/')
                            : null;

                        if ($cleanPath && str_starts_with($cleanPath, 'Provinces/')) {
                            $cleanPath = 'provinces/' . substr($cleanPath, strlen('Provinces/'));
                        }

                        $imageUrl = !$cleanPath
                            ? $fallbackImage
                            : (str_starts_with($cleanPath, 'http')
                                ? $cleanPath
                                : asset('storage/' . $cleanPath));
                    @endphp

                    <a href="{{ route('provinces.show', $province->id) }}"
                       class="group overflow-hidden rounded-xl bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                        <!-- Province Image -->
                        <div class="h-56 overflow-hidden bg-gray-200">
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $province->name }}"
                                onerror="this.onerror=null;this.src='{{ $fallbackImage }}';"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                            >
                        </div>

                        <!-- Province Information -->
                        <div class="p-6">

                            <h3 class="text-xl font-bold text-gray-800 group-hover:text-blue-600">
                                {{ $province->name }}
                            </h3>

                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-gray-600">
                                {{ $province->description ?? 'Explore the beautiful destinations and attractions of this province.' }}
                            </p>

                            <div class="mt-5 flex items-center justify-between">

                                <span class="text-sm text-gray-500">
                                    {{ $province->destinations_count ?? 0 }} Destinations
                                </span>

                                <span class="font-medium text-blue-600">
                                    Explore →
                                </span>

                            </div>

                        </div>

                    </a>

                @endforeach

            </div>

        @else

            <div class="rounded-xl bg-white py-16 text-center shadow-sm">

                <h3 class="text-xl font-semibold text-gray-700">
                    No Provinces Found
                </h3>

                <p class="mt-3 text-gray-500">
                    Provinces will appear here after they are added to the database.
                </p>

            </div>

        @endif

    </section>

</div>

@endsection
