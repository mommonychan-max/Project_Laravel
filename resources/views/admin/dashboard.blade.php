@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('page-heading', 'Dashboard Overview')

@section('content')

<div class="mb-8">

    <h1 class="text-2xl font-bold text-gray-800">
        Welcome to Admin Dashboard
    </h1>

    <p class="mt-2 text-gray-500">
        Manage your Cambodia Tourism website from here.
    </p>

</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

    <!-- Provinces -->
    <div class="rounded-xl bg-white p-6 shadow-sm">

        <p class="text-sm font-medium text-gray-500">
            Total Provinces
        </p>

        <h2 class="mt-3 text-3xl font-bold text-blue-600">
            {{ $totalProvinces }}
        </h2>

        <a href="{{ route('provinces.index') }}"
           class="mt-4 inline-block text-sm font-medium text-blue-600 hover:underline">
            View Provinces →
        </a>

    </div>

    <!-- Destinations -->
    <div class="rounded-xl bg-white p-6 shadow-sm">

        <p class="text-sm font-medium text-gray-500">
            Total Destinations
        </p>

        <h2 class="mt-3 text-3xl font-bold text-green-600">
            {{ $totalDestinations }}
        </h2>

        <div class="mt-4 flex flex-wrap gap-3">

            <a href="{{ route('destinations.index') }}"
               class="text-sm font-medium text-green-600 hover:underline">
                View Destinations →
            </a>

            <a href="{{ route('admin.destinations.index') }}"
               class="text-sm font-medium text-blue-600 hover:underline">
                Manage Destinations →
            </a>

        </div>

    </div>

    <!-- Website -->
    <div class="rounded-xl bg-white p-6 shadow-sm">

        <p class="text-sm font-medium text-gray-500">
            Website Status
        </p>

        <h2 class="mt-3 text-3xl font-bold text-gray-800">
            Active
        </h2>

        <a href="{{ route('home') }}"
           class="mt-4 inline-block text-sm font-medium text-gray-600 hover:underline">
            Visit Website →
        </a>

    </div>

</div>

<!-- Recent Destinations -->
<div class="mt-10 rounded-xl bg-white p-6 shadow-sm">

    <div class="flex flex-wrap items-center justify-between gap-4">

        <h2 class="text-xl font-bold text-gray-800">
            Recent Destinations
        </h2>

        <a href="{{ route('admin.destinations.index') }}"
           class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800">
            + Add Destination
        </a>

    </div>

    <div class="mt-6 overflow-x-auto">

        <table class="w-full text-left">

            <thead>
                <tr class="border-b text-sm text-gray-500">
                    <th class="pb-4">Destination</th>
                    <th class="pb-4">Province</th>
                    <th class="pb-4">Category</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentDestinations as $destination)

                    <tr class="border-b last:border-0">

                        <td class="py-4 font-medium text-gray-800">
                            {{ $destination->name }}
                        </td>

                        <td class="py-4 text-gray-600">
                            {{ $destination->province->name ?? 'No Province' }}
                        </td>

                        <td class="py-4 text-gray-600">
                            {{ $destination->category ?? 'Uncategorized' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3"
                            class="py-8 text-center text-gray-500">
                            No destinations added yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
