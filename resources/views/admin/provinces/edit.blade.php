
@extends('admin.layouts.app')

@section('content')

<div class="mx-auto max-w-3xl p-6">

    <div class="mb-6">
        <a href="{{ route('admin.provinces.index') }}"
           class="text-sm font-medium text-blue-600 hover:text-blue-800">
            ← Back to Provinces
        </a>

        <h1 class="mt-3 text-2xl font-bold text-slate-800">
            Edit Province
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

        <form
            action="{{ route('admin.provinces.update', $province->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <!-- Province Name -->
            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Province Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $province->name) }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none"
                >
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label class="mb-2 block font-medium text-slate-700">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="5"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none"
                >{{ old('description', $province->description) }}</textarea>
            </div>

            <!-- Current Province Photo -->
            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Current Province Photo
                </label>

                @if($province->image)
                    <img
                        src="{{ str_starts_with($province->image, 'http')
                            ? $province->image
                            : asset('storage/' . $province->image) }}"
                        alt="{{ $province->name }}"
                        class="mb-4 h-48 w-full max-w-md rounded-lg object-cover"
                    >
                @else
                    <p class="mb-4 text-sm text-slate-500">
                        No photo uploaded yet.
                    </p>
                @endif
            </div>

            <!-- Upload New Province Photo -->
            <div class="mb-6">
                <label
                    for="image"
                    class="mb-2 block font-medium text-slate-700"
                >
                    Upload New Province Photo
                </label>

                <input
                    type="file"
                    name="image"
                    id="image"
                    accept="image/*"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none"
                >

                <p class="mt-2 text-sm text-slate-500">
                    Choose a JPG, JPEG, PNG, or WEBP image.
                    Leave empty to keep the current photo.
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3">
                <button
                    type="submit"
                    class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800"
                >
                    Update Province
                </button>

                <a
                    href="{{ route('admin.provinces.index') }}"
                    class="rounded-lg bg-slate-100 px-5 py-3 font-semibold text-slate-700 hover:bg-slate-200"
                >
                    Cancel
                </a>
            </div>

        </form>
    </div>

</div>

@endsection
