@extends('admin.layouts.app')

@section('content')

<div class="mx-auto max-w-3xl p-6">

    <div class="mb-6">
        <a href="{{ route('admin.provinces.index') }}"
           class="text-sm font-medium text-blue-600 hover:text-blue-800">
            ← Back to Provinces
        </a>

        <h1 class="mt-3 text-2xl font-bold text-slate-800">
            Add Province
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

        <form action="{{ route('admin.provinces.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Province Name
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Example: Siem Reap"
                       class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">
            </div>

            <div class="mb-6">
                <label class="mb-2 block font-medium text-slate-700">
                    Description
                </label>

                <textarea name="description"
                          rows="5"
                          placeholder="Write a short description about this province..."
                          class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">
                    Save Province
                </button>

                <a href="{{ route('admin.provinces.index') }}"
                   class="rounded-lg bg-slate-100 px-5 py-3 font-semibold text-slate-700 hover:bg-slate-200">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</div>

@endsection
