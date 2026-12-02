@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Archaeowell offers Archaeology Skills Diagnostic, Stratigraphy Data Coaching, Artifact Literacy Block, Broad St Field Lab, Archaeology Field Cohort, and Site Director Progress Review across Athens, Five Points, North Campus, Watkinsville & Greater Athens.</p>
        <div class="grid-3">
            @foreach([
                ['archaeology-skills-diagnostic','Archaeology Skills Diagnostic','https://images.unsplash.com/photo-1518533969194-3d859f1a9b68?auto=format&fit=crop&w=1600&q=80'],
                ['stratigraphy-data-coaching','Stratigraphy Data Coaching','https://images.unsplash.com/photo-1500530855697-b586d7ba3b2d?auto=format&fit=crop&w=1600&q=80'],
                ['artifact-literacy-block','Artifact Literacy Block','https://images.unsplash.com/photo-1476514525535-07fb3b4e736a?auto=format&fit=crop&w=1600&q=80'],
                ['broad-st-field-lab','Broad St Field Lab','https://images.unsplash.com/photo-1559027615-cd071f6e638c?auto=format&fit=crop&w=1600&q=80'],
                ['archaeology-field-cohort','Archaeology Field Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['site-director-progress-review','Site Director Progress Review','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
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
