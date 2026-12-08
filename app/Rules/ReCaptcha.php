<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReCaptcha implements Rule
{
    public function __construct()
    {
    }

    /**
     * Verify the Google reCAPTCHA token.
     *
     * - Wrong / expired / missing token: rejected.
     * - Google unreachable, timeout or HTTP error: ALLOWED (fail-open) and logged,
     *   so a Google outage never blocks a real enquiry.
     */
    public function passes($attribute, $value)
    {
        if (!is_string($value) || trim($value) === '') {
            return false;
        }

        $secret = config('services.recaptcha.secret') ?: env('GOOGLE_RECAPTCHA_SECRET');
        if (empty($secret)) {
            Log::error('ReCaptcha: secret key is not configured; enquiry allowed (fail-open).');
            return true;
        }

        try {
            $response = Http::asForm()
                ->timeout(8)
                ->connectTimeout(8)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret'   => $secret,
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);
        } catch (\Throwable $e) {
            Log::warning('ReCaptcha: Google not reachable, enquiry allowed (fail-open): ' . $e->getMessage());
            return true;
        }

        if ($response->failed()) {
            Log::warning('ReCaptcha: Google returned HTTP ' . $response->status() . ', enquiry allowed (fail-open).');
            return true;
        }

        $json = $response->json();
        if (!is_array($json) || !array_key_exists('success', $json)) {
            Log::warning('ReCaptcha: unreadable answer from Google, enquiry allowed (fail-open).');
            return true;
        }

        return (bool) $json['success'];
    }

    public function message()
    {
        return 'Please tick the "I am not a robot" box and submit again.';
    }
}
