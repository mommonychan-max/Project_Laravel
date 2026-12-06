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

    <a href="{{ route('provinces.show', $province) }}"
       class="block overflow-hidden rounded-2xl bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

        {{-- Province Image --}}
        <img src="{{ asset('storage/' . $province->image) }}"
             alt="{{ $province->name }}"
             class="h-64 w-full object-cover">

        {{-- Province Information --}}
        <div class="p-6">

            <p class="text-sm text-orange-500">
                Cambodia
            </p>

            <h2 class="mt-2 text-xl font-bold text-gray-900">
                {{ $province->name }}
            </h2>

            <p class="mt-3 text-gray-600">
                Explore tourist attractions and destinations in
                {{ $province->name }}, Cambodia.
            </p>

            <span class="mt-5 inline-block font-medium text-blue-600">
                Explore Province →
            </span>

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
