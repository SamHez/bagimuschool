@props(['action'])

@if (\App\Support\Turnstile::required() && \App\Support\Turnstile::configured())
    <div class="form-field">
        <div class="cf-turnstile" data-sitekey="{{ config('workflows.turnstile.site_key') }}" data-action="{{ $action }}" data-size="compact" data-refresh-expired="auto"></div>
        <noscript><p>Enable JavaScript to complete the security check before submitting.</p></noscript>
        @error('cf-turnstile-response')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce
@endif
