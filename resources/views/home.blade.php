
@extends('layouts.app')

@section('title', 'Explore Cambodia | Cambodia Tourism')

@section('content')

<!-- Hero Section -->
<section class="relative overflow-hidden bg-blue-950">

    <div class="absolute inset-0">
        <img
            src="https://images.unsplash.com/photo-1539650116574-75c0c6d73f6e?auto=format&fit=crop&w=2000&q=85"
            alt="Cambodia temple"
            class="h-full w-full object-cover opacity-40"
        >
    </div>

    <div class="relative mx-auto max-w-7xl px-6 py-28 text-center text-white">

        <span class="rounded-full bg-white/20 px-5 py-2 text-sm">
            Welcome to the Kingdom of Wonder
        </span>

        <h1 class="mt-8 text-4xl font-bold leading-tight md:text-6xl">
            Discover the Beauty<br>
            of <span class="text-orange-400">Cambodia</span>
        </h1>

        <p class="mx-auto mt-6 max-w-2xl text-lg text-blue-100">
            Explore beautiful provinces, ancient temples, peaceful
            beaches, and unforgettable destinations across Cambodia.
        </p>

        <!-- Search Box -->
        <form
            action="{{ route('home') }}"
            method="GET"
            class="mx-auto mt-10 flex max-w-2xl flex-col gap-3
                   rounded-2xl bg-white p-3 shadow-xl sm:flex-row"
        >

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Where do you want to go?"
                class="w-full rounded-xl px-5 py-3 text-slate-700
                       outline-none"
            >

            <button
                type="submit"
                class="rounded-xl bg-blue-700 px-8 py-3
                       font-semibold text-white hover:bg-blue-800"
            >
                Search
            </button>

        </form>

    </div>
</section>


<!-- Province Section -->
<section id="provinces" class="mx-auto max-w-7xl px-6 py-20">

    <div class="flex flex-col justify-between gap-4 sm:flex-row
                sm:items-end">

        <div>
            <p class="font-semibold uppercase tracking-wider text-orange-500">
                Explore Cambodia
            </p>

            <h2 class="mt-2 text-3xl font-bold text-slate-900">
                Discover Our Provinces
            </h2>

            <p class="mt-3 text-slate-500">
                Every province has its own beauty and story.
            </p>
        </div>

        <a
            href="#provinces"
            class="font-semibold text-blue-700 hover:text-blue-900"
        >
            View All Provinces →
        </a>

    </div>

    <!-- Province Cards -->
    <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

        @forelse($provinces as $province)

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm
                        transition hover:-translate-y-1 hover:shadow-lg">

                @if($province->image)

                    <img
                        src="{{ $province->image }}"
                        alt="{{ $province->name }}"
                        class="h-52 w-full object-cover"
                    >

                @else

                    <div class="flex h-52 w-full items-center justify-center
                                bg-blue-100">
                        <span class="text-5xl">📍</span>
                    </div>

                @endif

                <div class="p-5">

                    <p class="text-sm text-orange-500">
                        Cambodia
                    </p>

                    <h3 class="mt-2 text-xl font-bold text-slate-900">
                        {{ $province->name }}
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        {{ $province->description }}
                    </p>

                    <a
                        href="#destinations"
                        class="mt-4 inline-block font-semibold text-blue-700
                               hover:text-blue-900"
                    >
                        Explore Province →
                    </a>

                </div>

            </div>

        @empty

            <div class="col-span-full rounded-xl bg-blue-50 p-8 text-center">
                <p class="text-slate-600">
                    No provinces found. Please add province data to the database.
                </p>
            </div>

        @endforelse

    </div>

</section>


<!-- Popular Destinations -->
<section id="destinations" class="bg-white py-20">

    <div class="mx-auto max-w-7xl px-6">

        <p class="font-semibold uppercase tracking-wider text-orange-500">
            Must Visit
        </p>

        <h2 class="mt-2 text-3xl font-bold text-slate-900">
            Popular Destinations
        </h2>

        <p class="mt-3 text-slate-500">
            Discover some of Cambodia's most beautiful places.
        </p>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @forelse($destinations as $destination)

                <div class="overflow-hidden rounded-2xl border border-slate-100
                            bg-white shadow-sm transition
                            hover:-translate-y-1 hover:shadow-lg">

                    <!-- Destination Image -->
                    @if($destination->image)

                        <img
                            src="{{ str_starts_with($destination->image, 'http')
                                ? $destination->image
                                : asset('storage/' . $destination->image) }}"
                            alt="{{ $destination->name }}"
                            class="h-56 w-full object-cover"
                        >

                    @else

                        <div class="flex h-56 w-full items-center justify-center
                                    bg-blue-100">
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

                        @if($destination->category)

                            <span class="mt-2 inline-block rounded-full
                                         bg-blue-50 px-3 py-1 text-xs
                                         font-medium text-blue-700">
                                {{ $destination->category }}
                            </span>

                        @endif

                        <p class="mt-4 text-sm leading-6 text-slate-600">
                            {{ $destination->description }}
                        </p>

                        <!-- Destination Detail Link -->
                        <a
                            href="{{ route('destinations.detail', $destination->slug) }}"
                            class="mt-5 inline-block font-semibold text-blue-700
                                   hover:text-blue-900"
                        >
                            Explore Destination →
                        </a>

                    </div>

                </div>

            @empty

                <div class="col-span-full rounded-xl bg-blue-50 p-8 text-center">
                    <p class="text-slate-600">
                        No destinations found yet.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

</section>


<!-- About Section -->
<section id="about" class="mx-auto max-w-7xl px-6 py-20">

    <div class="rounded-3xl bg-blue-50 p-10 text-center">

        <h2 class="text-3xl font-bold text-blue-950">
            Your Journey Starts Here
        </h2>

        <p class="mx-auto mt-4 max-w-2xl text-slate-600">
            Cambodia Tourism Guide helps travelers discover
            destinations, learn about local places, and plan
            their next adventure.
        </p>

    </div>

</section>

@endsection
