@extends('admin.layouts.admin')

@section('title', 'Customers & Patrons')
@section('page-title', 'Client Patrons Archive')

@section('content')
    <div class="space-y-6">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex justify-between items-center text-xs">
            <form action="{{ route('admin.customers.index') }}" method="GET" class="flex items-center gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, phone..."
                       class="p-2 border border-slate-300 rounded-lg w-72 focus:outline-none focus:border-amber-500">
                <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-700 transition">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.customers.index') }}" class="text-rose-600 hover:underline">Reset</a>
                @endif
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4">Patron Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Phone</th>
                        <th class="p-4">Orders Placed</th>
                        <th class="p-4">Registered Date</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 font-bold text-slate-900">{{ $customer->name }}</td>
                            <td class="p-4 text-slate-600">{{ $customer->email }}</td>
                            <td class="p-4 text-slate-600">{{ $customer->phone ?: 'Not provided' }}</td>
                            <td class="p-4 font-semibold text-slate-800">{{ $customer->orders_count }} order(s)</td>
                            <td class="p-4 text-slate-500">{{ $customer->created_at->format('M d, Y') }}</td>
                            <td class="p-4 text-right">
                                <a href="{{ route('admin.customers.show', $customer->id) }}" class="text-amber-600 hover:underline font-semibold">View Profile</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-slate-400">No patrons registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-200">
                {{ $customers->links() }}
            </div>
        </div>
    </div>
@endsection
