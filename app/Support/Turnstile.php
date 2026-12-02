<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class Turnstile
{
    public static function required(): bool
    {
        return app()->isProduction() || config('workflows.turnstile.enabled');
    }

    public static function configured(): bool
    {
        return filled(config('workflows.turnstile.site_key')) && filled(config('workflows.turnstile.secret_key'));
    }

    public static function verify(Request $request, string $action): void
    {
        if (! static::required()) {
            return;
        }

        $token = $request->input('cf-turnstile-response');
        if (static::configured() && is_string($token) && $token !== '' && strlen($token) <= 2048) {
            try {
                $response = Http::asForm()->acceptJson()->connectTimeout(3)->timeout(6)
                    ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                        'secret' => config('workflows.turnstile.secret_key'),
                        'response' => $token,
                    ]);

                $hostname = config('workflows.turnstile.hostname') ?: parse_url((string) config('app.url'), PHP_URL_HOST);
                $checkHostname = app()->isProduction() || filled(config('workflows.turnstile.hostname'));
                if ($response->successful() && $response->json('success') === true
                    && $response->json('action') === $action
                    && (! $checkHostname || (filled($hostname) && $response->json('hostname') === $hostname))) {
                    return;
                }
            } catch (ConnectionException) {
                // Give visitors a chance to retry without accepting an unverified submission.
            }
        }

        throw ValidationException::withMessages([
            'cf-turnstile-response' => 'We could not verify the security check. Complete it again before sending.',
        ]);
    }
}
