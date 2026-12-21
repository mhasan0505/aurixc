@extends('front.layouts.app')

@section('title', 'Sign In | Aurixc Account')

@section('content')
    <div class="max-w-md mx-auto px-4 py-10 sm:py-16">
        <x-card class="p-6 sm:p-10 rounded-2xl shadow-sm border border-slate-200 space-y-6">
            <div class="text-center space-y-2">
                <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Account Access</span>
                <h1 class="font-heading text-2xl sm:text-3xl text-slate-900 font-bold">Sign In</h1>
                <p class="text-xs text-slate-500">Track your gadget orders, warranty status, and order history.</p>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <x-input
                    label="Email Address"
                    name="email"
                    type="email"
                    :value="old('email')"
                    placeholder="user@example.com"
                    :required="true"
                />

                <x-input
                    label="Password"
                    name="password"
                    type="password"
                    placeholder="••••••••"
                    :required="true"
                />

                <div class="flex items-center justify-between pt-1 text-xs">
                    <label class="flex items-center space-x-2 cursor-pointer text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-bold text-xs uppercase tracking-wider py-3.5 rounded-xl shadow-md transition duration-200">
                    Sign In
                </button>
            </form>

            <div class="border-t border-slate-100 pt-4 text-center text-xs text-slate-500 space-y-3">
                <p>Don't have an account? <a href="{{ route('register') }}" class="text-slate-900 font-bold hover:underline">Create an account &rarr;</a></p>
                <div class="text-[11px] bg-slate-50 p-2.5 rounded-xl text-slate-600 border border-slate-200">
                    <p class="font-bold text-slate-800">Demo Customer Account:</p>
                    <p>Email: <span class="font-mono font-bold text-slate-900">customer@example.com</span> | Pass: <span class="font-mono">Password123!</span></p>
                </div>
            </div>
        </x-card>
    </div>
@endsection
