@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Homepodforge offers Co-op Placement Skills Diagnostic, Multi-Age Math Coaching, Literature Circle Block, Congress Ave Co-op Lab, Family Learning Cohort, and Co-op Lead Progress Review across Austin, Round Rock, Cedar Park, Georgetown & Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['co-op-placement-skills-diagnostic','Co-op Placement Skills Diagnostic','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['multi-age-math-coaching','Multi-Age Math Coaching','https://images.unsplash.com/photo-1523054095088-730842fa8617?auto=format&fit=crop&w=1600&q=80'],
                ['literature-circle-block','Literature Circle Block','https://images.unsplash.com/photo-1503676267106-b40a9e28b816?auto=format&fit=crop&w=1600&q=80'],
                ['congress-ave-co-op-lab','Congress Ave Co-op Lab','https://images.unsplash.com/photo-1524177904796-058fe73fb303?auto=format&fit=crop&w=1600&q=80'],
                ['family-learning-cohort','Family Learning Cohort','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['co-op-lead-progress-review','Co-op Lead Progress Review','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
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
