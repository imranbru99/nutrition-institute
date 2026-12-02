@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nutriforge offers Dietary Assessment Diagnostic, Macro-Math Coaching, Clinical Nutrition Block, Michigan Avenue Kitchen Lab, Nutrition Science Cohort, and Registered Dietitian Progress Review across Chicago, Loop, Lincoln Park, Evanston & Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['dietary-assessment-diagnostic','Dietary Assessment Diagnostic','https://images.unsplash.com/photo-1490645935967-10de6d4575ae?auto=format&fit=crop&w=1600&q=80'],
                ['macro-math-coaching','Macro-Math Coaching','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80'],
                ['clinical-nutrition-block','Clinical Nutrition Block','https://images.unsplash.com/photo-1498837167922-ddd556994c7f?auto=format&fit=crop&w=1600&q=80'],
                ['michigan-avenue-kitchen-lab','Michigan Avenue Kitchen Lab','https://images.unsplash.com/photo-1490812557786-973e3c34416f?auto=format&fit=crop&w=1600&q=80'],
                ['nutrition-science-cohort','Nutrition Science Cohort','https://images.unsplash.com/photo-1546554137-7d0e79a0f52c?auto=format&fit=crop&w=1600&q=80'],
                ['registered-dietitian-progress-review','Registered Dietitian Progress Review','https://images.unsplash.com/photo-1494979878371-67d29c629b7e?auto=format&fit=crop&w=1600&q=80'],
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
