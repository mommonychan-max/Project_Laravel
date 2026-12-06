@extends('layouts.app')

@section('title', 'About Us | Cambodia Tourism')

@section('content')

<!-- About Header -->
<section class="bg-blue-950 py-16 text-center text-white">

    <div class="mx-auto max-w-7xl px-6">

        <p class="font-semibold uppercase tracking-wider text-orange-400">
            About Our Website
        </p>

        <h1 class="mt-3 text-4xl font-bold md:text-5xl">
            Discover Cambodia With Us
        </h1>

        <p class="mx-auto mt-5 max-w-2xl leading-7 text-blue-100">
            Learn about Cambodia's beautiful destinations,
            provinces, culture, and history.
        </p>

    </div>

</section>

<!-- About Content -->
<section class="mx-auto max-w-7xl px-6 py-16">

    <div class="grid items-center gap-10 md:grid-cols-2">

        <!-- Image -->
        <div>

            <img
                src="https://upload.wikimedia.org/wikipedia/commons/f/ff/Satellite_image_of_Cambodia_in_January_2002.jpg?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=original"
                alt="Cambodian temple"
                class="h-80 w-full rounded-2xl object-cover shadow-md"
            >

        </div>

        <!-- Text -->
        <div>

            <p class="font-semibold uppercase tracking-wider text-orange-500">
                Cambodia Tourism Guide
            </p>

            <h2 class="mt-3 text-3xl font-bold text-blue-950">
                Your Guide to the Kingdom of Wonder
            </h2>

            <p class="mt-5 leading-7 text-slate-600">
                Cambodia Tourism is a destination guide designed
                to help visitors explore the beauty of Cambodia.
            </p>

            <p class="mt-4 leading-7 text-slate-600">
                From ancient temples and historic places to
                beautiful beaches and peaceful natural landscapes,
                Cambodia has many wonderful places to discover.
            </p>

            <p class="mt-4 leading-7 text-slate-600">
                Our website provides information about provinces
                and destinations, including descriptions,
                visitor information, photos, and map locations.
            </p>

            <a
                href="{{ route('destinations.index') }}"
                class="mt-7 inline-block rounded-lg bg-blue-700
                       px-6 py-3 font-semibold text-white
                       hover:bg-blue-800"
            >
                Explore Destinations
            </a>

        </div>

    </div>

</section>

<!-- Features -->
<section class="bg-blue-50 py-16">

    <div class="mx-auto max-w-7xl px-6">

        <div class="text-center">

            <h2 class="text-3xl font-bold text-blue-950">
                What You Can Explore
            </h2>

            <p class="mt-3 text-slate-600">
                Discover more about Cambodia through our website.
            </p>

        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

            <!-- Provinces -->
            <div class="rounded-2xl bg-white p-6 shadow-sm">

                <div class="text-4xl"></div>

                <h3 class="mt-4 text-xl font-bold text-slate-900">
                    Provinces
                </h3>

                <p class="mt-3 leading-6 text-slate-600">
                    Explore different provinces and learn
                    about their unique places.
                </p>

                <a
                    href="{{ route('provinces.index') }}"
                    class="mt-4 inline-block font-semibold text-blue-700
                           hover:text-blue-900"
                >
                    View Provinces →
                </a>

            </div>

            <!-- Destinations -->
            <div class="rounded-2xl bg-white p-6 shadow-sm">

                <div class="text-4xl"></div>

                <h3 class="mt-4 text-xl font-bold text-slate-900">
                    Destinations
                </h3>

                <p class="mt-3 leading-6 text-slate-600">
                    Find beautiful temples, beaches,
                    mountains, and tourist attractions.
                </p>

                <a
                    href="{{ route('destinations.index') }}"
                    class="mt-4 inline-block font-semibold text-blue-700
                           hover:text-blue-900"
                >
                    View Destinations →
                </a>

            </div>

            <!-- Maps -->
            <div class="rounded-2xl bg-white p-6 shadow-sm">

                <div class="text-4xl"></div>

                <h3 class="mt-4 text-xl font-bold text-slate-900">
                    Location & Maps
                </h3>

                <p class="mt-3 leading-6 text-slate-600">
                    Check destination locations and use maps
                    to help plan your visit.
                </p>

            </div>

        </div>

    </div>

</section>

@endsection
