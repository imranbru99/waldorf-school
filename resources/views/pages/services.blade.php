@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oakrhythm offers Admissions Tour, Waldorf Enrollment, Eurythmy & Handwork Block, Parent Conference, After-School Care, and Summer Rhythm Camp across Ashland, Medford, Talent, Phoenix OR & Rogue Valley.</p>
        <div class="grid-3">
            @foreach([
                ['admissions-tour','Admissions Tour','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80'],
                ['waldorf-enrollment','Waldorf Enrollment','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['eurythmy-handwork-block','Eurythmy & Handwork Block','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['parent-conference','Parent Conference','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['after-school-care','After-School Care','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
                ['summer-rhythm-camp','Summer Rhythm Camp','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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
