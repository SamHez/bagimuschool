<section class="wrap section school-admissions">
    <div class="visit-band" data-reveal>
        <div>
            @if (\App\Support\Site::registrationOpen())
                <p class="kicker registration-kicker">Registration is ongoing</p>
            @endif
            <h2>Make Bagimu your next step.</h2>
            <p>Explore Early Years and Primary, ask about a place for your child, or arrange a visit to our school.</p>
            <div class="actions">
                <a class="button" href="{{ route('admissions', absolute: false) }}">Explore admissions <span class="link-arrow" aria-hidden="true"></span></a>
                <a class="text-link" href="{{ route('contact', ['visit' => 1], absolute: false) }}#enquiry">Plan a visit</a>
            </div>
        </div>
        <x-school-photo photo="pupils" class="admissions-photo" sizes="(max-width: 720px) 90vw, 40vw" />
    </div>
</section>
