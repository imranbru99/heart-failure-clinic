@extends('layouts.app')

@section('title', 'Cardiora Heart Failure Clinic')
@section('meta_description', 'Boston GDMT titration, remote weight boards, and infusion-day clocks — so every heart-failure file has a clear next medication step.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cardiora<br>Heart Failure Clinic</h1>
        <p>Boston GDMT titration, remote weight boards, and infusion-day clocks — so every heart-failure file has a clear next medication step.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book HF clinic visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse HF services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cardiora provides GDMT titration clinics, remote weight monitoring, IV diuretic infusion days, device clinic handoffs, advanced HF referrals, and caregiver education visits across Metro Boston.</p>
        <div class="grid-3">
            @foreach([
                ['gdmt-titration-clinic','GDMT Titration','Med steps on one board.','https://images.unsplash.com/photo-1556909114-f6e7ad7d9601?auto=format&fit=crop&w=1600&q=80'],
                ['remote-weight-monitoring','Remote Weights','Daily scale alerts.','https://images.unsplash.com/photo-1573497019940-c28a57d18df1?auto=format&fit=crop&w=1600&q=80'],
                ['iv-diuretic-infusion-day','Infusion Day','Same-day diuretic windows.','https://images.unsplash.com/photo-1504439905071-c0f33ab9a19e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why MetroWest chooses Cardiora</h2>
        <p class="lede">A heart failure clinic that treats GDMT titration, remote scales, and infusion days as one board — not three portals that never sync.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Titration boards that stick</h3>
                <p>Med steps live on the patient case.</p>
            </div>
            <div class="panel">
                <h3>Remote weights tracked</h3>
                <p>Daily scale alerts share one file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run HF ops</h3>
                <p>Visits, inventory, invoices, and infusion slots stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cardiora ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Active HF patients</div>
                    <div class="metric"><strong>$142k</strong> Pipeline</div>
                    <div class="metric"><strong>21</strong> Infusions this week</div>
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
