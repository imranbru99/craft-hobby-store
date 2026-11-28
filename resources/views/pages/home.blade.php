@extends('layouts.app')

@section('title', 'Loomlight Craft Co')
@section('meta_description', 'Madison craft & hobby store for yarn, kits, workshops, and makerspace nights — class seats and inventory reserved in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Loomlight<br>Craft Co</h1>
        <p>Madison craft & hobby store for yarn, kits, workshops, and makerspace nights — class seats and inventory reserved in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a workshop seat</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse craft services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Loomlight offers yarn retail, craft kits, workshop classes, custom framing guidance, makerspace rentals, and party craft nights across Dane County.</p>
        <div class="grid-3">
            @foreach([
                ['yarn-retail','Yarn Retail','Dye-lot tracked fibers.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['workshop-class','Workshop Class','Seats with materials reserved.','https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80'],
                ['party-craft-night','Party Craft Night','Private kits for groups.','https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Madison makers choose Loomlight</h2>
        <p class="lede">A craft shop where yarn lots, kit builds, and class rosters share one system — not a whiteboard that loses your seat.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Yarn with dye lots</h3>
                <p>Lot numbers stay on inventory so projects match.</p>
            </div>
            <div class="panel">
                <h3>Workshop seats that stick</h3>
                <p>Class capacity and kit pulls reserve together.</p>
            </div>
            <div class="panel">
                <h3>Makerspace with checklists</h3>
                <p>Tool kits and room bookings invoice cleanly.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Loomlight ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Open kits</div>
                    <div class="metric"><strong>$28k</strong> Monthly sales</div>
                    <div class="metric"><strong>18</strong> Class seats</div>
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
