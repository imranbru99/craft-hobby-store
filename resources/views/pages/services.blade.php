@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Loomlight offers yarn retail, craft kits, workshop classes, custom framing guidance, makerspace rentals, and party craft nights across Dane County.</p>
        <div class="grid-3">
            @foreach([
                ['yarn-retail','Yarn Retail','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['craft-kits','Craft Kits','https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80'],
                ['workshop-class','Workshop Class','https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1600&q=80'],
                ['framing-guidance','Framing Guidance','https://images.unsplash.com/photo-1482160549825-59d1b23cb208?auto=format&fit=crop&w=1600&q=80'],
                ['makerspace-rental','Makerspace Rental','https://images.unsplash.com/photo-1609207825181-52d3214556dd?auto=format&fit=crop&w=1600&q=80'],
                ['party-craft-night','Party Craft Night','https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?auto=format&fit=crop&w=1600&q=80'],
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
