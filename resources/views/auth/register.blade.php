@extends('Layouts.layout1')

@section('title', 'Register | Online Shop')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gradient-to-r from-indigo-100 via-white to-indigo-100 py-12">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-10">
        <h2 class="text-3xl font-bold text-center text-indigo-600 mb-6">Create Your Account</h2>
        <p class="text-center text-gray-500 mb-8">Sign up to start shopping with us</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <x-input-label for="name" :value="__('Name')" class="block text-gray-700 font-semibold mb-2"/>
                <x-text-input id="name" class="block w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                              type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-1 text-red-500 text-sm" />
            </div>

            <!-- Email -->
            <div class="mb-4">
                <x-input-label for="email" :value="__('Email')" class="block text-gray-700 font-semibold mb-2"/>
                <x-text-input id="email" class="block w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                              type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-500 text-sm" />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <x-input-label for="password" :value="__('Password')" class="block text-gray-700 font-semibold mb-2"/>
                <x-text-input id="password" class="block w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                              type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-500 text-sm" />
            </div>

            <!-- Confirm Password -->
            <div class="mb-6">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="block text-gray-700 font-semibold mb-2"/>
                <x-text-input id="password_confirmation" class="block w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                              type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-red-500 text-sm" />
            </div>

            <!-- Submit -->
            <x-primary-button class="w-full py-3 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-semibold mb-4">
                {{ __('Register') }}
            </x-primary-button>

            <!-- Login link -->
            <p class="text-center text-gray-500 text-sm">
                Already registered?
                <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Log in</a>
            </p>
        </form>
    </div>
</section>
@endsection
