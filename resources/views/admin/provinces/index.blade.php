@extends('admin.layouts.app')

@section('content')

<div class="p-6">

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Province Management
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Manage provinces in Cambodia Tourism.
            </p>
        </div>

        <a href="{{ route('admin.provinces.create') }}"
           class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">
            + Add Province
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full text-left">
            <thead class="bg-slate-100 text-sm text-slate-600">
                <tr>
                    <th class="px-6 py-4">#</th>
                    <th class="px-6 py-4">Province Name</th>
                    <th class="px-6 py-4">Slug</th>
                    <th class="px-6 py-4">Destinations</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse($provinces as $province)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-4 font-medium text-slate-800">
                            {{ $province->name }}
                        </td>

                        <td class="px-6 py-4 text-slate-500">
                            {{ $province->slug }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $province->destinations_count }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.provinces.edit', $province) }}"
                                   class="font-medium text-blue-600 hover:text-blue-800">
                                    Edit
                                </a>

                                <form action="{{ route('admin.provinces.destroy', $province) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this province?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="font-medium text-red-600 hover:text-red-800">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                            No provinces found. Click Add Province to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
