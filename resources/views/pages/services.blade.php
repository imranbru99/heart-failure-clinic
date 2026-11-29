@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cardiora provides GDMT titration clinics, remote weight monitoring, IV diuretic infusion days, device clinic handoffs, advanced HF referrals, and caregiver education visits across Metro Boston.</p>
        <div class="grid-3">
            @foreach([
                ['gdmt-titration-clinic','GDMT Titration Clinic','https://images.unsplash.com/photo-1556909114-f6e7ad7d9601?auto=format&fit=crop&w=1600&q=80'],
                ['remote-weight-monitoring','Remote Weight Monitoring','https://images.unsplash.com/photo-1573497019940-c28a57d18df1?auto=format&fit=crop&w=1600&q=80'],
                ['iv-diuretic-infusion-day','IV Diuretic Infusion Day','https://images.unsplash.com/photo-1504439905071-c0f33ab9a19e?auto=format&fit=crop&w=1600&q=80'],
                ['device-clinic-handoff','Device Clinic Handoff','https://images.unsplash.com/photo-1584438784894-fa80e85c2d7f?auto=format&fit=crop&w=1600&q=80'],
                ['advanced-hf-referral','Advanced HF Referral','https://images.unsplash.com/photo-1556909114-f6e7ad7d9601?auto=format&fit=crop&w=1600&q=80'],
                ['caregiver-education-visit','Caregiver Education Visit','https://images.unsplash.com/photo-1573497019940-c28a57d18df1?auto=format&fit=crop&w=1600&q=80'],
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
