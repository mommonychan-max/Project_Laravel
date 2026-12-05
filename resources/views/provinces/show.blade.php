@extends('layouts.app')

@section('title', $province->name . ' - Cambodia Tourism')

@section('content')

<div class="min-h-screen bg-gray-50">

    <!-- Province Header -->
    <section class="bg-blue-600 py-16 text-white">
        <div class="mx-auto max-w-7xl px-6">

            <a href="{{ route('provinces.index') }}"
               class="text-sm text-blue-100 hover:text-white">
                ← Back to Provinces
            </a>

            <h1 class="mt-6 text-4xl font-bold">
                {{ $province->name }}
            </h1>

            <p class="mt-4 max-w-2xl text-lg leading-8 text-blue-100">
                {{ $province->description ?? 'Discover the beautiful destinations of ' . $province->name . '.' }}
            </p>

        </div>
    </section>

    <!-- Province Information -->
    <section class="mx-auto max-w-7xl px-6 py-12">

        @if($province->image)

            <div class="mb-12 overflow-hidden rounded-xl shadow-sm">
                <img
                    src="{{ str_starts_with($province->image, 'http')
                        ? $province->image
                        : asset('storage/' . $province->image) }}"
                    alt="{{ $province->name }}"
                    class="h-80 w-full object-cover"
                >
            </div>

        @endif

        <!-- Destinations -->
        <div class="mb-8">

            <h2 class="text-3xl font-bold text-gray-800">
                Destinations in {{ $province->name }}
            </h2>

            <p class="mt-2 text-gray-500">
                Explore attractions and places to visit in this province.
            </p>

        </div>

        @if($destinations->count() > 0)

            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">

                @foreach($destinations as $destination)

                    <a href="{{ route('destinations.detail', $destination->slug) }}"
                       class="group overflow-hidden rounded-xl bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                        <!-- Destination Image -->
                        <div class="h-56 overflow-hidden bg-gray-200">

                            @if($destination->image)

                                <img
                                    src="{{ str_starts_with($destination->image, 'http')
                                        ? $destination->image
                                        : asset('storage/' . $destination->image) }}"
                                    alt="{{ $destination->name }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                >

                            @else

                                <div class="flex h-full items-center justify-center text-gray-400">
                                    No Image Available
                                </div>

                            @endif

                        </div>

                        <!-- Destination Details -->
                        <div class="p-6">

                            @if($destination->category)

                                <span class="text-sm font-medium text-blue-600">
                                    {{ $destination->category }}
                                </span>

                            @endif

                            <h3 class="mt-2 text-xl font-bold text-gray-800 group-hover:text-blue-600">
                                {{ $destination->name }}
                            </h3>

                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-gray-600">
                                {{ $destination->description }}
                            </p>

                            <div class="mt-5 font-medium text-blue-600">
                                View Details →
                            </div>

                        </div>

                    </a>

                @endforeach

            </div>

        @else

            <div class="rounded-xl bg-white py-16 text-center shadow-sm">

                <h3 class="text-xl font-semibold text-gray-700">
                    No Destinations Yet
                </h3>

                <p class="mt-3 text-gray-500">
                    Destinations for this province will appear here once added.
                </p>

            </div>

        @endif

    </section>

</div>

@endsection
