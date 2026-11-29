@extends('layouts.app')

@section('title', 'Zenithwake Space Broker')
@section('meta_description', 'Houston space tourism with zenith boards, provider windows, and flight holds on one chart - not a waitlist rumor that loses the next training slot.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Zenithwake<br>Space Broker</h1>
        <p>Houston space tourism with zenith boards, provider windows, and flight holds on one chart - not a waitlist rumor that loses the next training slot.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a space flight brief</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse broker services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Zenithwake provides zenith briefs, provider-match desks, flight stacks, kit routing, transfer logistics, and flight-week support across Houston space corridors.</p>
        <div class="grid-3">
            @foreach([
                ['zenith-brief','Zenith Brief','Mission class and dates first.','https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1600&q=80'],
                ['provider-match-desk','Provider Match Desk','Medical notes before deposits.','https://images.unsplash.com/photo-1449844908441-8829872d2607?auto=format&fit=crop&w=1600&q=80'],
                ['flight-stack','Flight Stack','Training through last pad day.','https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Houston travelers choose Zenithwake</h2>
        <p class="lede">A space tourism broker that treats zenith briefs, provider desks, and flight logistics as one continuum clients can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Zenith boards that stick</h3>
                <p>Provider notes and training live with the flight.</p>
            </div>
            <div class="panel">
                <h3>Flight windows that do not drift</h3>
                <p>Training holds sit beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run space broker ops</h3>
                <p>Flights, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Zenithwake ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12</strong> Flight briefs in pipeline</div>
                    <div class="metric"><strong>$2.4M</strong> Booking pipeline</div>
                    <div class="metric"><strong>6</strong> Open brief slots</div>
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
