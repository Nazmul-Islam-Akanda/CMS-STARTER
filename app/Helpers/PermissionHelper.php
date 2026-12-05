<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

function checkAdminPermission($permission)
{
    $user = Auth::user();

    if (!$user || !$user->roles) {
        return false;
    }

    if($user->roles->name === "Super-Admin"){
        return true;
    }
    
    return $user->roles->permissions->contains('slug', $permission);
}

function placeholderImage(): string
{
    return asset('images/default.svg');
}



function sanitizePhoneNumber(?string $number): ?string
{
    if (! $number) {
        return null;
    }

    $normalized = preg_replace('/[^0-9+]/', '', trim($number));
    $normalized = preg_replace('/(?!^)\+/', '', $normalized);
    $digits = ltrim($normalized, '+');

    return preg_match('/^[0-9]{7,15}$/', $digits) ? $normalized : null;
}


function sanitizeEmail(?string $email): ?string
{
    if (empty($email)) {
        return null;
    }

    $email = strtolower(trim($email));
    $email = preg_replace('/\s+/', '', $email);
    $email = str_replace([',', ';'], '.', $email);
    $email = rtrim($email, ".,;");
    $email = preg_replace('/\.{2,}/', '.', $email);

    if (substr_count($email, '@') > 1) {
        $parts = explode('@', $email);
        $email = array_shift($parts) . '@' . implode('', $parts);
    }

    return filter_var($email, FILTER_SANITIZE_EMAIL);
}

function verifyCaptcha(string $token): bool
{
    try {
        $response = Http::asForm()->post(
            'https://challenges.cloudflare.com/turnstile/v0/siteverify',
            [
                'secret'   => config('services.turnstile.secret'),
                'response' => $token,
            ]
        );
        
        return $response->json('success') === true;

    } catch (\Throwable $e) {
        Log::error('Captcha verification failed: ' . $e->getMessage());
        return false;
    }
}
