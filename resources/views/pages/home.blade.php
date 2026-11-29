@extends('layouts.app')

@section('title', 'Fumarift Geothermal Circuits')
@section('meta_description', 'Reno geothermal trips with steam boards, vent windows, and field holds on one chart - not a flyer that loses the next access hour.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Fumarift<br>Geothermal Circuits</h1>
        <p>Reno geothermal trips with steam boards, vent windows, and field holds on one chart - not a flyer that loses the next access hour.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a geothermal tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse geothermal services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fumarift provides steam briefs, vent-match desks, field stacks, kit routing, transfer logistics, and trip-week support across Reno geothermal corridors.</p>
        <div class="grid-3">
            @foreach([
                ['steam-brief','Steam Brief','Fields and dates first.','https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80'],
                ['vent-match-desk','Vent Match Desk','Hazard notes before tickets.','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['field-stack','Field Stack','Days through last fumarole evening.','https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Reno travelers choose Fumarift</h2>
        <p class="lede">A geothermal tour operator that treats steam briefs, vent desks, and field logistics as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Steam boards that stick</h3>
                <p>Vent notes and heat windows live with the tour.</p>
            </div>
            <div class="panel">
                <h3>Field windows that do not drift</h3>
                <p>Access holds sit beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run geothermal ops</h3>
                <p>Tours, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Fumarift ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Geothermal tours in pipeline</div>
                    <div class="metric"><strong>$510k</strong> Booking pipeline</div>
                    <div class="metric"><strong>10</strong> Open brief slots</div>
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
