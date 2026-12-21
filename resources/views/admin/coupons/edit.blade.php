@extends('admin.layouts.admin')

@section('title', 'Edit Coupon')
@section('page-title', 'Edit Coupon: ' . $coupon->code)

@section('content')
    <div class="max-w-xl bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Coupon Code *</label>
                <input type="text" name="code" required value="{{ old('code', $coupon->code) }}"
                       class="w-full p-2.5 border border-slate-300 rounded-lg uppercase font-mono focus:outline-none focus:border-amber-500">
                @error('code') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Type *</label>
                    <select name="type" required class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                        <option value="percent" {{ old('type', $coupon->type) == 'percent' ? 'selected' : '' }}>Percentage Discount (%)</option>
                        <option value="fixed" {{ old('type', $coupon->type) == 'fixed' ? 'selected' : '' }}>Fixed Amount (৳)</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Discount Value *</label>
                    <input type="number" step="0.01" name="value" required value="{{ old('value', $coupon->value) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Minimum Order Spend (৳)</label>
                    <input type="number" step="0.01" name="min_spend" value="{{ old('min_spend', $coupon->min_spend) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Maximum Discount Cap (৳)</label>
                    <input type="number" step="0.01" name="max_discount" value="{{ old('max_discount', $coupon->max_discount) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Usage Limit</label>
                    <input type="number" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit ?: $coupon->max_uses) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Expiry Date</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at', $coupon->expires_at ? $coupon->expires_at->format('Y-m-d') : '') }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="pt-2">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $coupon->is_active) ? 'checked' : '' }} class="rounded text-amber-500">
                    <span class="font-medium text-slate-700">Coupon Active</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end space-x-3">
                <a href="{{ route('admin.coupons.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-lg uppercase tracking-wider transition">Update Coupon</button>
            </div>
        </form>
    </div>
@endsection
