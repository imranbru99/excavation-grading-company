@extends('layouts.app')

@section('title', 'Cutgrade Excavation')
@section('meta_description', 'Clearing, rough grade, and drainage earthwork for Columbus sites — machine days logged, spoil tracked, and elevations checked before the next trade rolls in.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cutgrade<br>Excavation</h1>
        <p>Clearing, rough grade, and drainage earthwork for Columbus sites — machine days logged, spoil tracked, and elevations checked before the next trade rolls in.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a site quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View earthwork services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cutgrade handles site clearing, mass excavation, rough grading, drainage swales, utility trenching support, and final grade prep across Franklin County.</p>
        <div class="grid-3">
            @foreach([
                ['site-clearing','Site Clearing','Brush and debris with haul tickets.','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80'],
                ['rough-grading','Rough Grading','Pads ready for foundation trades.','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['drainage-swale','Drainage Cuts','Positive flow graded into the site.','https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Columbus builders call Cutgrade</h2>
        <p class="lede">Excavation crews who treat grade tolerances and haul tickets as part of the deliverable — not afterthoughts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Plan-set first</h3>
                <p>We pull elevations and utility notes before the first bucket swings.</p>
            </div>
            <div class="panel">
                <h3>Tracked machine days</h3>
                <p>Hours, spoil, and weather delays live on the job file.</p>
            </div>
            <div class="panel">
                <h3>Trade-ready handoffs</h3>
                <p>Rough grade leaves pads ready for foundation and utilities.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cutgrade ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Active sites</div>
                    <div class="metric"><strong>$380k</strong> Pipeline</div>
                    <div class="metric"><strong>6</strong> Machines</div>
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
