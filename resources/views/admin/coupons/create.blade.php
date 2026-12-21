@extends('admin.layouts.admin')

@section('title', 'Add Coupon')
@section('page-title', 'Create Discount Coupon')

@section('content')
    <div class="max-w-xl bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Coupon Code *</label>
                <input type="text" name="code" required value="{{ old('code') }}" placeholder="e.g. FESTIVE20"
                       class="w-full p-2.5 border border-slate-300 rounded-lg uppercase font-mono focus:outline-none focus:border-amber-500">
                @error('code') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Type *</label>
                    <select name="type" required class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                        <option value="percent" {{ old('type') == 'percent' ? 'selected' : '' }}>Percentage Discount (%)</option>
                        <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>Fixed Amount (৳)</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Discount Value *</label>
                    <input type="number" step="0.01" name="value" required value="{{ old('value') }}" placeholder="e.g. 10 or 500"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Minimum Order Spend (৳)</label>
                    <input type="number" step="0.01" name="min_spend" value="{{ old('min_spend') }}" placeholder="e.g. 3000"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Maximum Discount Cap (৳)</label>
                    <input type="number" step="0.01" name="max_discount" value="{{ old('max_discount') }}" placeholder="e.g. 2000"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Usage Limit (Total times)</label>
                    <input type="number" name="usage_limit" value="{{ old('usage_limit') }}" placeholder="e.g. 500"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Expiry Date</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at') }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="pt-2">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded text-amber-500">
                    <span class="font-medium text-slate-700">Coupon Active</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end space-x-3">
                <a href="{{ route('admin.coupons.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-lg uppercase tracking-wider transition">Save Coupon</button>
            </div>
        </form>
    </div>
@endsection
