@extends('front.layouts.app')

@section('title', 'Tech Buying Guides & Insights | Aurixc')

@section('content')
    <x-page-header
        tag="Gadget Insights"
        title="Tech Guides &amp; Gear Highlights"
        subtitle="In-depth buying guides and setup recommendations on fast GaN charging, pro mobile gaming gear, and studio wireless audio."
    />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-10">
            @foreach($lookbooks as $story)
                <x-lookbook-card :lookbook="$story" />
            @endforeach
        </div>

        <div class="pt-10">
            {{ $lookbooks->links() }}
        </div>
    </div>
@endsection
