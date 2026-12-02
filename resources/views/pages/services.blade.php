@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Speechforge offers Communication Skills Diagnostic, Phonetics & Metrics Coaching, Language Literacy Block, Macquarie Place Clinic Lab, Speech Pathology Cohort, and Lead Clinician Progress Review across Sydney, CBD, Darling Harbour, Parramatta & Greater Sydney.</p>
        <div class="grid-3">
            @foreach([
                ['communication-skills-diagnostic','Communication Skills Diagnostic','https://images.unsplash.com/photo-1573496351183-1acb0c5c5da6?auto=format&fit=crop&w=1600&q=80'],
                ['phonetics-metrics-coaching','Phonetics & Metrics Coaching','https://images.unsplash.com/photo-1582719508461-9050b1311a3a?auto=format&fit=crop&w=1600&q=80'],
                ['language-literacy-block','Language Literacy Block','https://images.unsplash.com/photo-1576761568255-cbba99eb4f8d?auto=format&fit=crop&w=1600&q=80'],
                ['macquarie-place-clinic-lab','Macquarie Place Clinic Lab','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['speech-pathology-cohort','Speech Pathology Cohort','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['lead-clinician-progress-review','Lead Clinician Progress Review','https://images.unsplash.com/photo-1517841904-3965f0e0f08f?auto=format&fit=crop&w=1600&q=80'],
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
