
@extends('layouts.app')

@section('title', 'Destinations | Cambodia Tourism')

@section('content')

<section class="bg-blue-950 py-16 text-center text-white">
    <div class="mx-auto max-w-7xl px-6">
        <p class="text-sm font-semibold uppercase tracking-wider text-orange-400">
            Explore Cambodia
        </p>

        <h1 class="mt-3 text-4xl font-bold">
            All Destinations
        </h1>

        <p class="mx-auto mt-4 max-w-2xl text-blue-100">
            Discover temples, beaches, mountains, and beautiful places
            throughout Cambodia.
        </p>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-16">

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-900">
            Explore Places
        </h2>

        <p class="mt-2 text-slate-500">
            Find your next destination in Cambodia.
        </p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

        @forelse($destinations as $destination)

            <a
                href="{{ route('destinations.detail', $destination->slug) }}"
                class="block overflow-hidden rounded-2xl border border-slate-100
                       bg-white shadow-sm transition duration-300
                       hover:-translate-y-1 hover:shadow-lg"
            >

                @if($destination->image)

                    <img
                        src="{{ str_starts_with($destination->image, 'http')
                            ? $destination->image
                            : asset('storage/' . $destination->image) }}"
                        alt="{{ $destination->name }}"
                        class="h-56 w-full object-cover"
                    >

                @else

                    <div class="flex h-56 items-center justify-center bg-blue-100">
                        <span class="text-5xl">🏞️</span>
                    </div>

                @endif

                <div class="p-6">

                    <p class="text-sm text-orange-500">
                        {{ $destination->province->name ?? 'Cambodia' }}
                    </p>

                    <h3 class="mt-2 text-xl font-bold text-slate-900">
                        {{ $destination->name }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        {{ $destination->description }}
                    </p>

                    <span
                        class="mt-5 inline-block font-semibold text-blue-700
                               hover:text-blue-900"
                    >
                        Explore Destination →
                    </span>

                </div>

            </a>

        @empty

            <div class="col-span-full rounded-xl bg-blue-50 p-8 text-center">
                <h3 class="font-semibold text-slate-800">
                    No destinations yet
                </h3>

                <p class="mt-2 text-slate-600">
                    Please add destinations to your database first.
                </p>

                <a href="{{ route('home') }}"
                   class="mt-4 inline-block font-semibold text-blue-700">
                    Back to Homepage
                </a>
            </div>

        @endforelse

    </div>

</section>

@endsection
