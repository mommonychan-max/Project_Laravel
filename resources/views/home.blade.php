@extends('layouts.app')

@section('title', 'Explore Cambodia | Cambodia Tourism')

@section('content')

<!-- Hero Section -->
<section class="relative bg-blue-950">

    <div class="absolute inset-0 overflow-hidden">
        <img
            src="https://whc.unesco.org/uploads/thumbs/site_0668_0067-1200-630-20151104115852-q70.webp"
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
            id="provinceSearchForm"
            action="{{ route('home') }}"
            method="GET"
            class="relative mx-auto mt-10 flex max-w-2xl flex-col gap-3
                   rounded-2xl bg-white p-3 shadow-xl sm:flex-row"
        >
            <div class="relative flex flex-1 items-center">
                <input
                    id="provinceSearchInput"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Where do you want to go? (Search province...)"
                    autocomplete="off"
                    class="w-full rounded-xl px-5 py-3 pr-10 text-slate-700 outline-none"
                >

                <button
                    id="clearProvinceSearch"
                    type="button"
                    aria-label="Clear search"
                    class="absolute right-3 top-1/2 hidden -translate-y-1/2 px-2 text-slate-400 hover:text-slate-600"
                >
                    ✕
                </button>

                <!-- Province Dropdown -->
                <div
                    id="provinceDropdown"
                    class="absolute left-0 right-0 top-full z-40 mt-3 hidden max-h-80 overflow-y-auto rounded-2xl border border-slate-100 bg-white text-left text-slate-800 shadow-2xl"
                >
                    <div class="border-b border-slate-100 px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Provinces in Cambodia
                    </div>
                    <div id="provinceDropdownList" class="divide-y divide-slate-100"></div>
                </div>
            </div>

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
    <div id="provinceCardsGrid" class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

        @forelse($provinces as $province)

            <div
                class="province-card overflow-hidden rounded-2xl bg-white shadow-sm
                       transition hover:-translate-y-1 hover:shadow-lg"
                data-name="{{ strtolower($province->name) }}"
                data-description="{{ strtolower($province->description ?? '') }}"
            >

                @if($province->image)

                    <img
                        src="{{ str_starts_with($province->image, 'http')
                            ? $province->image
                            : asset('storage/' . $province->image) }}"
                        alt="{{ $province->name }}"
                        class="h-52 w-full object-cover"
                    >

                @else

                    <img
                        src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=800&q=80"
                        alt="Cambodia landscape"
                        class="h-52 w-full object-cover"
                    >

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
                        href="{{ route('provinces.show', $province->id) }}"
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

    <!-- No Search Results Message -->
    <div id="noProvinceResults" class="mt-10 hidden rounded-xl bg-blue-50 p-8 text-center">
        <p class="text-slate-600">
            No matching provinces found for "<span id="noResultsQuery" class="font-semibold text-slate-800"></span>".
        </p>
        <button
            id="resetProvinceFilter"
            type="button"
            class="mt-4 inline-block rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800"
        >
            Show All Provinces
        </button>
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

@php
    $provincesList = $provinces->map(function ($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'description' => $p->description ?? '',
            'url' => route('provinces.show', $p->id),
        ];
    })->values();
@endphp

<script>
document.addEventListener('DOMContentLoaded', () => {
    const provincesData = @json($provincesList);

    const form = document.getElementById('provinceSearchForm');
    const input = document.getElementById('provinceSearchInput');
    const clearBtn = document.getElementById('clearProvinceSearch');
    const dropdown = document.getElementById('provinceDropdown');
    const dropdownList = document.getElementById('provinceDropdownList');
    const cards = Array.from(document.querySelectorAll('.province-card'));
    const noResultsBox = document.getElementById('noProvinceResults');
    const noResultsQuery = document.getElementById('noResultsQuery');
    const resetBtn = document.getElementById('resetProvinceFilter');

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function filterCards(query) {
        const q = query.trim().toLowerCase();
        let visibleCount = 0;

        cards.forEach((card) => {
            const name = card.dataset.name || '';
            const desc = card.dataset.description || '';
            const match = !q || name.includes(q) || desc.includes(q);
            card.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });

        if (q && visibleCount === 0) {
            noResultsQuery.textContent = query.trim();
            noResultsBox.classList.remove('hidden');
        } else {
            noResultsBox.classList.add('hidden');
        }
    }

    function renderDropdown(query) {
        const q = query.trim().toLowerCase();
        clearBtn.classList.toggle('hidden', query.length === 0);

        const matches = q
            ? provincesData.filter(
                (p) =>
                    p.name.toLowerCase().includes(q) ||
                    p.description.toLowerCase().includes(q)
              )
            : provincesData.slice(0, 6);

        if (matches.length === 0) {
            dropdownList.innerHTML = `
                <div class="px-4 py-4 text-sm text-slate-500">
                    No provinces found for "${escapeHtml(query.trim())}".
                </div>
            `;
        } else {
            dropdownList.innerHTML = matches
                .map(
                    (p) => `
                    <a
                        href="${escapeHtml(p.url)}"
                        class="flex items-start gap-3 px-4 py-3 transition hover:bg-blue-50"
                    >
                        <span class="mt-0.5 text-orange-500">📍</span>
                        <div class="min-w-0 flex-1">
                            <div class="font-semibold text-slate-900">${escapeHtml(p.name)}</div>
                            <div class="text-xs text-slate-500">Cambodia</div>
                        </div>
                    </a>
                `
                )
                .join('');
        }

        dropdown.classList.remove('hidden');
    }

    input.addEventListener('focus', () => {
        renderDropdown(input.value);
    });

    input.addEventListener('input', () => {
        renderDropdown(input.value);
        filterCards(input.value);
    });

    clearBtn.addEventListener('click', () => {
        input.value = '';
        clearBtn.classList.add('hidden');
        filterCards('');
        renderDropdown('');
        input.focus();
    });

    resetBtn.addEventListener('click', () => {
        input.value = '';
        clearBtn.classList.add('hidden');
        filterCards('');
        dropdown.classList.add('hidden');
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        filterCards(input.value);
        dropdown.classList.add('hidden');
        document.getElementById('provinces').scrollIntoView({ behavior: 'smooth' });
    });

    document.addEventListener('click', (e) => {
        if (!form.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    if (input.value.trim()) {
        filterCards(input.value);
    }
});
</script>

@endsection
