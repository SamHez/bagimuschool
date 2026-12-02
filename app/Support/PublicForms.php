<?php

namespace App\Support;

use App\Enums\SubmissionKind;
use App\Models\SiteSetting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PublicForms
{
    public static function notice(?SiteSetting $settings): ?string
    {
        if (Turnstile::required() && ! Turnstile::configured()) {
            return null;
        }

        if ($settings?->forms_enabled && filled($settings->privacy_notice)) {
            return $settings->privacy_notice;
        }

        return app()->environment('local', 'testing')
            ? 'The school uses the information you provide to review your submission and contact you about it.'
            : null;
    }

    public static function issue(Request $request, SubmissionKind $kind, string $notice, ?int $context = null): string
    {
        return Crypt::encryptString(implode('|', [
            Str::uuid(), $kind->value, $context, $request->session()->getId(), hash('sha256', $notice),
        ]));
    }

    public static function verify(Request $request, SubmissionKind $kind, string $notice, ?int $context = null): string
    {
        $token = $request->input('submission_token');
        $key = $scope = '';

        try {
            if (is_string($token) && strlen($token) <= 1000) {
                [$key, $scope] = array_pad(explode('|', Crypt::decryptString($token), 2), 2, '');
            }
        } catch (DecryptException) {
            $key = $scope = '';
        }

        $expected = implode('|', [$kind->value, $context, $request->session()->getId(), hash('sha256', $notice)]);

        if (! Str::isUuid($key) || ! hash_equals($expected, $scope)) {
            throw ValidationException::withMessages([
                'submission_token' => 'The form has changed or expired. Please review the current information and try again.',
            ]);
        }

        return $key;
    }
}
