@extends('layouts.public')

@section('title', 'About — Advance Resuscitation Academy')

@section('content')
<div class="bg-navy-900 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold">About Advance Resuscitation Academy</h1>
        <p class="mt-4 text-navy-300 max-w-2xl mx-auto">A professional medical education platform dedicated to resuscitation, emergency medicine, and critical care training.</p>
    </div>
</div>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-6">
    <x-card>
        <h2 class="text-xl font-bold text-navy-900">Our Mission</h2>
        <p class="mt-3 text-navy-700 leading-relaxed">We deliver rigorous, evidence-based education for healthcare professionals who care for patients in emergency and critical situations. Every course is designed to be practical, current, and clinically relevant.</p>
    </x-card>
    <x-card>
        <h2 class="text-xl font-bold text-navy-900">Our Approach</h2>
        <p class="mt-3 text-navy-700 leading-relaxed">We combine structured curricula, video instruction, written theory, downloadable resources, and rigorous assessment to ensure genuine competence — not just completion. Certificates reflect the training completed; they are not professional licences or clinical credentials unless explicitly stated.</p>
    </x-card>
    <x-card>
        <h2 class="text-xl font-bold text-navy-900">Our Audience</h2>
        <p class="mt-3 text-navy-700 leading-relaxed">Physicians, nurses, paramedics, and allied health professionals across Africa and beyond who seek accessible, world-class training.</p>
    </x-card>
</div>
@endsection