@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Medinstwell offers Pre-Med Skills Diagnostic, Biostatistics Coaching, Medical Terminology Block, Louisiana St Skills Lab, Pre-Med Learner Cohort, and Program Director Progress Review across Houston, Montrose, The Woodlands, Katy & Greater Houston.</p>
        <div class="grid-3">
            @foreach([
                ['pre-med-skills-diagnostic','Pre-Med Skills Diagnostic','https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?auto=format&fit=crop&w=1600&q=80'],
                ['biostatistics-coaching','Biostatistics Coaching','https://images.unsplash.com/photo-1559757142-5c350d11d9ad?auto=format&fit=crop&w=1600&q=80'],
                ['medical-terminology-block','Medical Terminology Block','https://images.unsplash.com/photo-1582750433449-648ed127bbfe?auto=format&fit=crop&w=1600&q=80'],
                ['louisiana-st-skills-lab','Louisiana St Skills Lab','https://images.unsplash.com/photo-1519494026892-80bbd65d0a35?auto=format&fit=crop&w=1600&q=80'],
                ['pre-med-learner-cohort','Pre-Med Learner Cohort','https://images.unsplash.com/photo-1538108562448-504aa89502bb?auto=format&fit=crop&w=1600&q=80'],
                ['program-director-progress-review','Program Director Progress Review','https://images.unsplash.com/photo-1579684385120-5ec95e93f3ea?auto=format&fit=crop&w=1600&q=80'],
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
