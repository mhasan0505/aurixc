@extends('front.layouts.app')

@section('title', $lookbook->title . ' | Aurixc Tech Guide')

@section('content')
    <x-page-header
        :tag="$lookbook->season"
        :title="$lookbook->title"
        :subtitle="$lookbook->excerpt"
        class="py-14 sm:py-18"
    />

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
        <div class="aspect-[16/9] rounded-2xl overflow-hidden shadow-sm border border-slate-200 bg-slate-50 flex items-center justify-center p-3 sm:p-6">
            <img src="{{ $lookbook->display_image }}" alt="{{ $lookbook->title }}" class="w-full h-full object-contain">
        </div>

        <div class="text-xs sm:text-sm text-slate-700 leading-relaxed font-normal space-y-4 whitespace-pre-line bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
            {!! nl2br(e($lookbook->content ?: $lookbook->description)) !!}
        </div>

        <div class="pt-6 border-t border-slate-200 text-center">
            <h3 class="font-heading text-xl sm:text-2xl text-slate-900 font-bold mb-2">Ready to Upgrade Your Setup?</h3>
            <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto mb-6">Explore the full range of authentic gadgets featured in this guide.</p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="{{ route('shop.index') }}" class="bg-slate-900 hover:bg-black text-white font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl transition shadow-sm">
                    Shop Featured Gadgets
                </a>
                <a href="{{ route('lookbook.index') }}" class="border border-slate-200 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl transition">
                    All Tech Guides
                </a>
            </div>
        </div>
    </div>
@endsection
