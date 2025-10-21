@extends('Layouts.layout1')

@section('title', 'Log In | Online Shop')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gradient-to-r from-indigo-100 via-white to-indigo-100 py-12">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-10">
        <h2 class="text-3xl font-bold text-center text-indigo-600 mb-8">Welcome Back!</h2>
        <p class="text-center text-gray-500 mb-6">Log in to your account to continue shopping</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <x-input-label for="email" :value="__('Email')" class="block text-gray-700 font-semibold mb-2"/>
                <x-text-input id="email" class="block w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                              type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-500 text-sm" />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <x-input-label for="password" :value="__('Password')" class="block text-gray-700 font-semibold mb-2"/>
                <x-text-input id="password" class="block w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                              type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-500 text-sm" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between mb-6">
                <label for="remember_me" class="inline-flex items-center text-gray-600">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                    <span class="ml-2 text-sm">Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:underline">Forgot your password?</a>
                @endif
            </div>

            <x-primary-button class="w-full py-3 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-semibold">
                {{ __('Log in') }}
            </x-primary-button>

            <p class="mt-6 text-center text-gray-500 text-sm">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Sign up</a>
            </p>
        </form>
    </div>
</section>
@endsection
