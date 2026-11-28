@extends('layouts.app')

@section('title', 'Oilwhisk Atelier')
@section('meta_description', 'Custom pet portraits in oil, watercolor, and digital media — reference reviews, progress proofs, and framed shipping tracked from commission deposit to delivery.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Oilwhisk<br>Atelier</h1>
        <p>Custom pet portraits in oil, watercolor, and digital media — reference reviews, progress proofs, and framed shipping tracked from commission deposit to delivery.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a commission</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View portrait options</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oilwhisk offers oil portraits, watercolor miniatures, digital illustration, memorial commissions, framed delivery, and multi-pet compositions across the Charleston Lowcountry.</p>
        <div class="grid-3">
            @foreach([
                ['oil-portrait','Oil Portrait','Layered classical oil likeness.','https://images.unsplash.com/photo-1558788353-f76d92427f16?auto=format&fit=crop&w=1600&q=80'],
                ['watercolor-miniature','Watercolor','Soft miniatures for shelves.','https://images.unsplash.com/photo-1574158622682-e40e69881006?auto=format&fit=crop&w=1600&q=80'],
                ['framed-delivery','Framed Delivery','Archival frames ready to ship.','https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why collectors commission Oilwhisk</h2>
        <p class="lede">A Charleston atelier that treats reference quality, proof rounds, and frame inventory as part of the art — not afterthoughts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Proof-first process</h3>
                <p>You approve likeness before final varnish or print.</p>
            </div>
            <div class="panel">
                <h3>Medium matched to pet</h3>
                <p>Oil, watercolor, or digital chosen for fur texture and timeline.</p>
            </div>
            <div class="panel">
                <h3>ERP-run commissions</h3>
                <p>Deposits, frames, and ship dates stay visible for studio and client.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Oilwhisk ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Active commissions</div>
                    <div class="metric"><strong>$67k</strong> Pipeline</div>
                    <div class="metric"><strong>24</strong> Frame kits</div>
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
