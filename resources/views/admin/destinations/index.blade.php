@extends('admin.layouts.app')

@section('content')

<div class="p-6">

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Destination Management
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Manage tourist destinations on your website.
            </p>
        </div>

        <a href="{{ route('admin.destinations.create') }}"
           class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">
            + Add Destination
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-lg bg-red-50 p-4 text-red-600">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full text-left">
            <thead class="bg-slate-100 text-sm text-slate-600">
                <tr>
                    <th class="px-5 py-4">#</th>
                    <th class="px-5 py-4">Destination</th>
                    <th class="px-5 py-4">Province</th>
                    <th class="px-5 py-4">Category</th>
                    <th class="px-5 py-4">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse($destinations as $destination)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-5 py-4">
                            <div class="font-medium text-slate-800">
                                {{ $destination->name }}
                            </div>
                            <div class="text-sm text-slate-500">
                                {{ $destination->slug }}
                            </div>
                        </td>

                        <td class="px-5 py-4 text-slate-600">
                            {{ $destination->province->name ?? 'No province' }}
                        </td>

                        <td class="px-5 py-4 text-slate-600">
                            {{ $destination->category ?? '—' }}
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.destinations.edit', $destination) }}"
                                   class="font-medium text-blue-600 hover:text-blue-800">
                                    Edit
                                </a>

                                <form action="{{ route('admin.destinations.destroy', $destination) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this destination?')">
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
                            No destinations found. Click Add Destination to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
