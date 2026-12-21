@extends('front.layouts.app')

@section('title', 'Register Account | Aurixc')

@section('content')
    <div class="max-w-md mx-auto px-4 py-10 sm:py-16">
        <x-card class="p-6 sm:p-10 rounded-2xl shadow-sm border border-slate-200 space-y-6">
            <div class="text-center space-y-2">
                <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Join Aurixc</span>
                <h1 class="font-heading text-2xl sm:text-3xl text-slate-900 font-bold">Create Account</h1>
                <p class="text-xs text-slate-500">Create an account for faster checkout and instant order tracking.</p>
            </div>

            <form action="{{ route('register.submit') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <x-input
                    label="Full Name"
                    name="name"
                    :value="old('name')"
                    placeholder="Your Full Name"
                    :required="true"
                />

                <x-input
                    label="Email Address"
                    name="email"
                    type="email"
                    :value="old('email')"
                    placeholder="user@example.com"
                    :required="true"
                />

                <x-input
                    label="Phone Number (Optional)"
                    name="phone"
                    :value="old('phone')"
                    placeholder="01711000000"
                />

                <x-input
                    label="Password (Minimum 8 characters)"
                    name="password"
                    type="password"
                    placeholder="••••••••"
                    :required="true"
                />

                <x-input
                    label="Confirm Password"
                    name="password_confirmation"
                    type="password"
                    placeholder="••••••••"
                    :required="true"
                />

                <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-bold text-xs uppercase tracking-wider py-3.5 rounded-xl shadow-md transition duration-200">
                    Register Account
                </button>
            </form>

            <div class="border-t border-slate-100 pt-4 text-center text-xs text-slate-500">
                <p>Already have an account? <a href="{{ route('login') }}" class="text-slate-900 font-bold hover:underline">Sign in &rarr;</a></p>
            </div>
        </x-card>
    </div>
@endsection
