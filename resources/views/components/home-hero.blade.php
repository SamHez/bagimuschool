@php($slides = [
    ['photo' => 'school-friends', 'kicker' => 'Early years and primary school in Wakiso', 'title' => 'Big ideas.', 'accent' => 'Bright beginnings.', 'text' => 'Children learn through play, build confidence and discover what they can do in a caring school community.', 'route' => 'admissions', 'action' => 'Explore admissions'],
    ['photo' => 'outdoor-games', 'kicker' => 'Early Years', 'title' => 'Learning begins', 'accent' => 'with play.', 'text' => 'Young children make friends, ask questions and discover new things by exploring together.', 'route' => 'early-years', 'action' => 'Explore Early Years'],
    ['photo' => 'outdoor-learning', 'kicker' => 'Primary school', 'title' => 'Small Steps,', 'accent' => 'Big Discoveries.', 'text' => 'Children grow in independence as they learn to share their ideas, cooperate and take responsibility.', 'route' => 'primary', 'action' => 'Explore Primary'],
])

<section class="home-hero" aria-label="Discover Bagimu" aria-roledescription="carousel" data-hero-slider>
    @foreach ($slides as $slide)
        <div class="hero-slide hero-slide-{{ $loop->iteration }}" data-hero-slide aria-label="{{ $loop->iteration }} of {{ count($slides) }}" role="group" aria-roledescription="slide" @if (!$loop->first) hidden @endif>
            <x-school-photo :photo="$slide['photo']" class="home-hero-image" sizes="(max-width: 720px) 100vw, 90vw" :priority="$loop->first" />
            <div class="wrap home-hero-inner">
                <div class="hero-copy">
                    <p class="kicker">{{ $slide['kicker'] }}</p>
                    @if ($loop->first)
                        <h1 class="hero-heading">{{ $slide['title'] }} <span>{{ $slide['accent'] }}</span></h1>
                    @else
                        <h2 class="hero-heading">{{ $slide['title'] }} <span>{{ $slide['accent'] }}</span></h2>
                    @endif
                    <p class="lead">{{ $slide['text'] }}</p>
                    <div class="actions">
                        <a class="button hero-action" href="{{ route($slide['route'], absolute: false) }}">{{ $slide['action'] }} <span class="link-arrow" aria-hidden="true"></span></a>
                        <a class="button hero-secondary" href="{{ route('contact', ['visit' => 1], absolute: false) }}#enquiry">Plan a visit</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    <x-hero-wave />
    <div class="hero-controls slider-buttons" data-hero-controls hidden>
        <button type="button" data-hero-step="-1" aria-label="Previous slide"><span class="link-arrow arrow-prev" aria-hidden="true"></span></button>
        <button type="button" data-hero-step="1" aria-label="Next slide"><span class="link-arrow" aria-hidden="true"></span></button>
    </div>
    <div class="hero-pills" data-hero-pills aria-label="Choose a slide" hidden>
        @foreach ($slides as $slide)
            <button type="button" data-hero-pick="{{ $loop->index }}" aria-label="Slide {{ $loop->iteration }} of {{ $loop->count }}" @if ($loop->first) aria-current="true" @endif></button>
        @endforeach
    </div>
    <span class="sr-only" aria-live="polite" data-hero-status></span>
</section>
