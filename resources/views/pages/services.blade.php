@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Alevelgate offers A-Level Admissions Visit, A-Level Enrollment, Oxbridge Prep Block, University Counseling Conference, Lab Intensive Block, and Summer A-Level Bootcamp across Manhattan, Brooklyn, Queens, Jersey City & Metro NYC.</p>
        <div class="grid-3">
            @foreach([
                ['a-level-admissions-visit','A-Level Admissions Visit','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['a-level-enrollment','A-Level Enrollment','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['oxbridge-prep-block','Oxbridge Prep Block','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['university-counseling-conference','University Counseling Conference','https://images.unsplash.com/photo-1504917591158-50959af42fc4?auto=format&fit=crop&w=1600&q=80'],
                ['lab-intensive-block','Lab Intensive Block','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['summer-a-level-bootcamp','Summer A-Level Bootcamp','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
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
