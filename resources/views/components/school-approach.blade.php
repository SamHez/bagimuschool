<section class="wrap approach-cards" aria-label="Our mission and philosophy">
    <article class="approach-card" data-reveal>
        <x-school-photo photo="pupils" sizes="(max-width: 720px) 40vw, 24vw" />
        <div><h2>Our mission</h2><p>{{ config('school-content.mission') }}</p></div>
    </article>
    <article class="approach-card" data-reveal>
        <x-school-photo photo="early-years" sizes="(max-width: 720px) 40vw, 24vw" />
        <div><h2>Our philosophy</h2><p>{{ config('school-content.philosophy') }}</p></div>
    </article>
</section>
