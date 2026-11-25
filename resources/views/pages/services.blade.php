@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Keelwright handles fiberglass and gelcoat, mechanical systems, haul-outs, through-hulls, bottom paint, and winterization across the Annapolis and Baltimore shoreline.</p>
        <div class="grid-3">
            @foreach([
                ['fiberglass-gelcoat','Fiberglass & Gelcoat','https://images.unsplash.com/photo-1605281317010-fe5ffe798166?auto=format&fit=crop&w=1600&q=80'],
                ['mechanical-systems','Mechanical Systems','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['haulout-bottom','Haul-Out & Bottom Work','https://images.unsplash.com/photo-1544551763-77ef2d0cfc6c?auto=format&fit=crop&w=1600&q=80'],
                ['through-hulls','Through-Hulls & Seacocks','https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?auto=format&fit=crop&w=1600&q=80'],
                ['winterization','Winterization Packages','https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1600&q=80'],
                ['survey-prep','Survey Prep','https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
