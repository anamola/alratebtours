@extends('front.layouts.rateb')

@section('title', 'من نحن')

@section('content')

<section class="page-hero">
    <div class="container">
        <span class="section-label" style="color:var(--gold-light);">تعرف علينا</span>
        <h1>من نحن</h1>
        <p>{{ $about['title'] ?? 'شركة الراتب للسياحة والسفر' }}</p>
    </div>
</section>

<section style="padding-top:60px;">
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <img src="{{ $about['image'] ?? 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800&q=80' }}" alt="الراتب للسياحة">
                @if(!empty($about['badge']))<div class="about-image-badge">{{ $about['badge'] }}</div>@endif
            </div>
            <div class="about-content">
                <h2>{{ $about['title'] ?? 'شركة الراتب للسياحة والسفر' }}</h2>
                <h3>{{ $about['subtitle'] ?? 'شريكك الموثوق في السفر والسياحة' }}</h3>
                @if(!empty($about['intro1']))<p>{{ $about['intro1'] }}</p>@endif
                @if(!empty($about['intro2']))<p>{{ $about['intro2'] }}</p>@endif
                <div class="about-pillars">
                    @if(!empty($about['mission']))<div class="pillar"><h4>مهمتنا</h4><p>{{ $about['mission'] }}</p></div>@endif
                    @if(!empty($about['vision']))<div class="pillar"><h4>رؤيتنا</h4><p>{{ $about['vision'] }}</p></div>@endif
                </div>
            </div>
        </div>
        <div class="values-grid" style="margin-top:48px;">
            @foreach($about['values'] ?? ['الإخلاص','النزاهة','الجودة','المسؤولية'] as $value)
                <div class="value-item"><i class="fas fa-check-circle"></i><br><span>{{ $value }}</span></div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="stats-grid" style="background:transparent;">
            @forelse($aboutStats as $stat)
                <div class="stat-card" style="background:var(--white);border:1px solid var(--gray-200);color:var(--navy);">
                    <div class="stat-number" style="color:var(--gold);">{{ $stat->number }}</div>
                    <h3>{{ $stat->label }}</h3>
                </div>
            @empty
                <div class="stat-card" style="background:var(--white);border:1px solid var(--gray-200);color:var(--navy);"><div class="stat-number" style="color:var(--gold);">50+</div><h3>دولة</h3></div>
            @endforelse
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>document.getElementById('siteHeader')?.classList.add('scrolled');</script>
@endsection
