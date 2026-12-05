@extends('layouts.app')

@section('title', 'Register | Cambodia Tourism')

@section('content')

<div class="flex min-h-[75vh] items-center justify-center px-6 py-12">

    <div class="w-full max-w-lg rounded-2xl bg-white p-8 shadow-lg">

        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-slate-800">
                Create Account
            </h1>

            <p class="mt-2 text-slate-500">
                Join Cambodia Tourism and explore Cambodia.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 p-4 text-sm text-red-600">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Full Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                    placeholder="Enter your full name">
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                    placeholder="Enter your email">
            </div>

            <div class="mb-5">
                <label class="mb-2 block font-medium text-slate-700">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                    placeholder="Create a password">
            </div>

            <div class="mb-6">
                <label class="mb-2 block font-medium text-slate-700">
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                    placeholder="Confirm your password">
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-blue-700 py-3 font-semibold text-white transition hover:bg-blue-800">
                Create Account
            </button>

        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Already have an account?
            <a href="{{ route('login') }}"
               class="font-semibold text-blue-700 hover:text-blue-900">
                Login
            </a>
        </p>

    </div>

</div>

@endsection
