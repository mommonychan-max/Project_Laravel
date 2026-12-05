
@extends('admin.layouts.app')

@section('content')

<div class="mx-auto max-w-4xl p-6">

    <div class="mb-6">
        <a href="{{ route('admin.destinations.index') }}"
           class="text-sm font-medium text-blue-600 hover:text-blue-800">
            ← Back to Destinations
        </a>

        <h1 class="mt-3 text-2xl font-bold text-slate-800">
            Add Destination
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

        <form action="{{ route('admin.destinations.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Destination Name *
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Example: Angkor Wat"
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
                            {{ old('province_id') == $province->id ? 'selected' : '' }}>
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
                       value="{{ old('category') }}"
                       placeholder="Temple, Nature, Historical..."
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Short Description
                </label>

                <textarea name="description"
                          rows="3"
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Full Description
                </label>

                <textarea name="full_description"
                          rows="5"
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">{{ old('full_description') }}</textarea>
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    History
                </label>

                <textarea name="history"
                          rows="4"
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">{{ old('history') }}</textarea>
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Address
                </label>

                <input type="text"
                       name="address"
                       value="{{ old('address') }}"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                <div class="mb-5">
                    <label class="mb-2 block font-medium text-slate-700">
                        Opening Hours
                    </label>

                    <input type="text"
                           name="opening_hours"
                           value="{{ old('opening_hours') }}"
                           placeholder="8:00 AM - 5:00 PM"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block font-medium text-slate-700">
                        Entrance Fee
                    </label>

                    <input type="text"
                           name="entrance_fee"
                           value="{{ old('entrance_fee') }}"
                           placeholder="Example: $10"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block font-medium text-slate-700">
                        Latitude
                    </label>

                    <input type="number"
                           step="any"
                           name="latitude"
                           value="{{ old('latitude') }}"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
                </div>

                <div class="mb-5">
                    <label class="mb-2 block font-medium text-slate-700">
                        Longitude
                    </label>

                    <input type="number"
                           step="any"
                           name="longitude"
                           value="{{ old('longitude') }}"
                           class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
                </div>

            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Google Maps URL
                </label>

                <input type="url"
                       name="google_maps_url"
                       value="{{ old('google_maps_url') }}"
                       placeholder="https://maps.google.com/..."
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
            </div>

            <div class="mb-6">
                <label class="mb-2 block font-medium text-slate-700">
                    Main Photo (optional)
                </label>

                <input type="file"
                       name="image"
                       accept="image/jpeg,image/png,image/webp"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3">

                <p class="mt-2 text-sm text-slate-500">
                    JPG, PNG, or WEBP. Maximum 2 MB.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit"
                        class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">
                    Save Destination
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
