@extends('layouts.app')

@section('title', 'Keelwright Marine Repair')
@section('meta_description', 'Fiberglass, gelcoat, haul-outs, and mechanical turnarounds for Chesapeake Bay boats — documented jobs from survey to splash.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Keelwright<br>Marine Repair</h1>
        <p>Fiberglass, gelcoat, haul-outs, and mechanical turnarounds for Chesapeake Bay boats — documented jobs from survey to splash.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a yard estimate</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore repair services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Keelwright handles fiberglass and gelcoat, mechanical systems, haul-outs, through-hulls, bottom paint, and winterization across the Annapolis and Baltimore shoreline.</p>
        <div class="grid-3">
            @foreach([
                ['fiberglass-gelcoat','Fiberglass & Gelcoat','Structural repairs that surveyors can trust.','https://images.unsplash.com/photo-1605281317010-fe5ffe798166?auto=format&fit=crop&w=1600&q=80'],
                ['mechanical-systems','Mechanical Systems','Engines and drives diagnosed before teardown.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['haulout-bottom','Haul-Out & Bottom','Lift, wash, barrier, and antifoul on schedule.','https://images.unsplash.com/photo-1544551763-77ef2d0cfc6c?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Keelwright</h2>
        <p class="lede">Bay-side techs who treat osmosis, stringers, and through-hulls as systems — not weekend patch kits.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Survey-ready repairs</h3>
                <p>We photograph damage, quote scopes, and document materials so surveyors and insurers see the same story.</p>
            </div>
            <div class="panel">
                <h3>Haul-out coordination</h3>
                <p>Travel-lift slots, bottom work, and splash dates tracked so you are not waiting on mystery yard queues.</p>
            </div>
            <div class="panel">
                <h3>ERP-run yard</h3>
                <p>Jobs, parts, invoices, and appointments live in one stack for captains and marina managers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Keelwright ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Open repairs</div>
                    <div class="metric"><strong>$128k</strong> Yard pipeline</div>
                    <div class="metric"><strong>54</strong> Parts SKUs</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
