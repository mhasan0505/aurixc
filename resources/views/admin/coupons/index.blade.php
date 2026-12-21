@extends('admin.layouts.admin')

@section('title', 'Discount Coupons')
@section('page-title', 'Privilege Vouchers & Coupons')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <p class="text-xs text-slate-500">Configure promotional vouchers for loyal patrons.</p>
            <a href="{{ route('admin.coupons.create') }}" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-4 py-2 rounded-lg text-xs uppercase tracking-wider transition">
                + New Coupon
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4">Voucher Code</th>
                        <th class="p-4">Discount</th>
                        <th class="p-4">Min. Spend</th>
                        <th class="p-4">Redemptions</th>
                        <th class="p-4">Expires</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($coupons as $coupon)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 font-mono font-bold text-slate-900">{{ $coupon->code }}</td>
                            <td class="p-4 font-semibold text-slate-800">
                                {{ $coupon->type === 'percent' ? $coupon->value . '% off' : '৳' . number_format($coupon->value) . ' flat' }}
                            </td>
                            <td class="p-4 text-slate-600">
                                {{ $coupon->min_spend ? '৳' . number_format($coupon->min_spend) : 'None' }}
                            </td>
                            <td class="p-4 font-mono">
                                {{ $coupon->used_count ?: $coupon->uses_count }} / {{ $coupon->usage_limit ?: ($coupon->max_uses ?: '∞') }}
                            </td>
                            <td class="p-4 text-slate-500">
                                {{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : 'Never' }}
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $coupon->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $coupon->is_active ? 'Active' : 'Disabled' }}
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-3">
                                <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="text-amber-600 hover:underline font-semibold">Edit</a>
                                <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this coupon?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-semibold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-slate-400">No coupons recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-200">
                {{ $coupons->links() }}
            </div>
        </div>
    </div>
@endsection
