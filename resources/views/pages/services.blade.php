@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearcurrent handles freshwater maintenance, reef polishing, water changes, equipment service, algae remediation, and new-tank cycling support across Tampa Bay.</p>
        <div class="grid-3">
            @foreach([
                ['freshwater-maintenance','Freshwater Maintenance','https://images.unsplash.com/photo-1524704654690-b56af26e9bf2?auto=format&fit=crop&w=1600&q=80'],
                ['reef-polishing-visit','Reef Polishing Visit','https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1600&q=80'],
                ['water-change-service','Water Change Service','https://images.unsplash.com/photo-1522069169877-c996ed0908d0?auto=format&fit=crop&w=1600&q=80'],
                ['equipment-service','Equipment Service','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
                ['algae-remediation','Algae Remediation','https://images.unsplash.com/photo-1583212292454-1fe6229603b7?auto=format&fit=crop&w=1600&q=80'],
                ['new-tank-cycling','New-Tank Cycling Support','https://images.unsplash.com/photo-1437623889155-075d4f4e78f2?auto=format&fit=crop&w=1600&q=80'],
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
