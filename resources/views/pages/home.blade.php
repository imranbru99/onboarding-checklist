@extends('layouts.app')

@section('title', 'Onboard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Onboard</h1>
        <p>Onboard is a step for a new person, the day it is due, and whether it is done.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Onboarding</a>
        </div>
        <ul><li><strong>Person</strong> — stored on each Onboarding Checklist record.</li><li><strong>Step</strong> — stored on each Onboarding Checklist record.</li><li><strong>Due</strong> — stored on each Onboarding Checklist record.</li><li><strong>Done</strong> — stored on each Onboarding Checklist record.</li></ul>
    </div>
</section>
@endsection
