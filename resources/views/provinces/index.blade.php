@extends('layouts.app')

@section('title', 'Explore Provinces - Cambodia Tourism')

@section('content')

<div class="min-h-screen bg-[#F8FAFC]">

    <!-- ================= PAGE HEADER ================= -->
    <section class="bg-[#1B2755] py-20 text-center text-white">

        <div class="mx-auto max-w-7xl px-6">

            <p class="text-sm font-bold uppercase tracking-widest text-[#F28C28]">
                Explore Cambodia's Provinces
            </p>

            <h1 class="mt-4 text-4xl font-bold leading-tight md:text-5xl">
                Discover beautiful places and unique experiences
                across Cambodia.
            </h1>

            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-blue-100 md:text-lg">
                Discover temples, beaches, mountains, and beautiful places
                throughout Cambodia.
            </p>

        </div>

    </section>


    <!-- ================= PROVINCES SECTION ================= -->
    <section class="mx-auto max-w-7xl px-6 py-16">

        <!-- Section Heading -->
        <div class="mb-10">

            <p class="text-sm font-bold uppercase tracking-wider text-[#F28C28]">
                Travel & Discover
            </p>

            <h2 class="mt-2 text-3xl font-bold text-[#1B2755]">
                All Provinces
            </h2>

            <p class="mt-3 text-gray-500">
                Choose a province to explore its destinations.
            </p>

        </div>


        <!-- Province Cards -->
        @if($provinces->count() > 0)

            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">

                @foreach($provinces as $province)

                    <a href="{{ route('provinces.show', $province) }}"
                       class="group block overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                        <!-- Province Image -->
                        <div class="overflow-hidden">

                            <img
                                src="{{ asset('storage/' . $province->image) }}"
                                alt="{{ $province->name }}"
                                class="h-64 w-full object-cover transition duration-500 group-hover:scale-105"
                            >

                        </div>


                        <!-- Province Information -->
                        <div class="p-6">

                            <p class="text-sm font-semibold uppercase tracking-wide text-[#F28C28]">
                                Cambodia
                            </p>

                            <h2 class="mt-2 text-xl font-bold text-[#1B2755] transition group-hover:text-[#F28C28]">
                                {{ $province->name }}
                            </h2>

                            <p class="mt-3 leading-relaxed text-gray-500">
                                Explore tourist attractions and destinations in
                                {{ $province->name }}, Cambodia.
                            </p>


                            <!-- Explore Button -->
                            <div class="mt-6 flex items-center justify-between border-t border-gray-100 pt-4">

                                <span class="font-semibold text-[#1B2755] transition group-hover:text-[#F28C28]">
                                    Explore Province
                                </span>

                                <span class="text-lg text-[#F28C28] transition group-hover:translate-x-1">
                                    →
                                </span>

                            </div>

                        </div>

                    </a>

                @endforeach

            </div>


        @else

            <!-- Empty State -->
            <div class="rounded-2xl border border-gray-100 bg-white px-6 py-20 text-center shadow-sm">

                <h3 class="text-xl font-bold text-[#1B2755]">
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