
@extends('admin.layouts.app')

@section('content')

<div class="mx-auto max-w-4xl p-6">

    <div class="mb-6">
        <a href="{{ route('admin.destinations.index') }}"
           class="text-sm font-medium text-blue-600 hover:text-blue-800">
            ← Back to Destinations
        </a>

        <h1 class="mt-3 text-2xl font-bold text-slate-800">
            Edit Destination
        </h1>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">

        @if($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 p-4 text-red-600">
                <ul class="list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.destinations.update', $destination) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Destination Name *
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $destination->name) }}"
                       required
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Province *
                </label>

                <select name="province_id"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
                    <option value="">Select Province</option>

                    @foreach($provinces as $province)
                        <option value="{{ $province->id }}"
                            {{ old('province_id', $destination->province_id) == $province->id ? 'selected' : '' }}>
                            {{ $province->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Category
                </label>

                <input type="text"
                       name="category"
                       value="{{ old('category', $destination->category) }}"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Short Description
                </label>

                <textarea name="description"
                          rows="3"
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">{{ old('description', $destination->description) }}</textarea>
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Full Description
                </label>

                <textarea name="full_description"
                          rows="5"
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">{{ old('full_description', $destination->full_description) }}</textarea>
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    History
                </label>

                <textarea name="history"
                          rows="4"
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">{{ old('history', $destination->history) }}</textarea>
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Address
                </label>

                <input type="text"
                       name="address"
                       value="{{ old('address', $destination->address) }}"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                <div class="mb-5">
                    <label class="mb-2 block font-medium text-slate-700">
                        Opening Hours
                    </label>

                    <input type="text"
                           name="opening_hours"
                           value="{{ old('opening_hours', $destination->opening_hours) }}"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block font-medium text-slate-700">
                        Entrance Fee
                    </label>

                    <input type="text"
                           name="entrance_fee"
                           value="{{ old('entrance_fee', $destination->entrance_fee) }}"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block font-medium text-slate-700">
                        Latitude
                    </label>

                    <input type="number"
                           step="any"
                           name="latitude"
                           value="{{ old('latitude', $destination->latitude) }}"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block font-medium text-slate-700">
                        Longitude
                    </label>

                    <input type="number"
                           step="any"
                           name="longitude"
                           value="{{ old('longitude', $destination->longitude) }}"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
                </div>

            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Google Maps URL
                </label>

                <input type="url"
                       name="google_maps_url"
                       value="{{ old('google_maps_url', $destination->google_maps_url) }}"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
            </div>

            <div class="mb-6">
                <label class="mb-2 block font-medium text-slate-700">
                    Change Main Photo (optional)
                </label>

                @if($destination->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $destination->image) }}"
                             alt="{{ $destination->name }}"
                             class="h-40 rounded-lg object-cover">
                    </div>
                @endif

                <input type="file"
                       name="image"
                       accept="image/jpeg,image/png,image/webp"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3">

                <p class="mt-2 text-sm text-slate-500">
                    Leave this empty to keep the current photo. JPG, PNG, or WEBP, maximum 2 MB.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit"
                        class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">
                    Update Destination
                </button>

                <a href="{{ route('admin.destinations.index') }}"
                   class="rounded-lg bg-slate-100 px-5 py-3 font-semibold text-slate-700 hover:bg-slate-200">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</div>

@endsection
