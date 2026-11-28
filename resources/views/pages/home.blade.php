@extends('layouts.app')

@section('title', 'Clearcurrent Aquatics')
@section('meta_description', 'Salt and freshwater aquarium maintenance for Tampa Bay — water chemistry, filter service, and livestock checks logged so tanks stay stable between visits.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearcurrent<br>Aquatics</h1>
        <p>Salt and freshwater aquarium maintenance for Tampa Bay — water chemistry, filter service, and livestock checks logged so tanks stay stable between visits.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a tank visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View maintenance plans</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearcurrent handles freshwater maintenance, reef polishing, water changes, equipment service, algae remediation, and new-tank cycling support across Tampa Bay.</p>
        <div class="grid-3">
            @foreach([
                ['freshwater-maintenance','Freshwater Maintenance','Parameters logged with every visit.','https://images.unsplash.com/photo-1524704654690-b56af26e9bf2?auto=format&fit=crop&w=1600&q=80'],
                ['reef-polishing-visit','Reef Polishing Visit','Saltwater stability plus clean glass.','https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1600&q=80'],
                ['equipment-service','Equipment Service','Pumps, heaters, and media on route.','https://images.unsplash.com/photo-1522069169877-c996ed0908d0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Tampa tank owners hire Clearcurrent</h2>
        <p class="lede">Technicians who treat parameters, equipment, and algae as one system — not a wipe-and-leave glass polish.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Chemistry-first</h3>
                <p>Nitrate, alkalinity, and salinity notes live on every visit record.</p>
            </div>
            <div class="panel">
                <h3>Route-ready crews</h3>
                <p>Homes and lobby tanks scheduled with realistic travel windows.</p>
            </div>
            <div class="panel">
                <h3>ERP-run maintenance</h3>
                <p>Plans, media stock, and invoices stay visible for clients and techs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearcurrent ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>52</strong> Active tanks</div>
                    <div class="metric"><strong>$98k</strong> Pipeline</div>
                    <div class="metric"><strong>34</strong> Media kits</div>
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
