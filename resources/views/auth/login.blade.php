
@extends('layouts.app')

@section('title', 'Login - Cambodia Tourism')

@section('content')

<div class="flex min-h-[70vh] items-center justify-center bg-gray-50 px-6 py-12">

    <div class="w-full max-w-md rounded-xl bg-white p-8 shadow-sm">

        <div class="mb-8 text-center">

            <h1 class="text-3xl font-bold text-gray-800">
                Welcome Back
            </h1>

            <p class="mt-2 text-gray-500">
                Login to your Cambodia Tourism account
            </p>

        </div>

        @if($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 p-3 text-sm text-red-600">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">

            @csrf

            <div class="mb-5">

                <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    placeholder="Enter your email"
                >

            </div>

            <div class="mb-6">

                <label for="password" class="mb-2 block text-sm font-medium text-gray-700">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    placeholder="Enter your password"
                >

            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-blue-600 py-3 font-semibold text-white transition hover:bg-blue-700"
            >
                Login
            </button>

        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            Explore Cambodia's beautiful destinations.
        </p>

    </div>

</div>

@endsection
