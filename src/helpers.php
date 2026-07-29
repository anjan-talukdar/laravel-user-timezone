<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;

if (! function_exists('user_timezone')) {
    /**
     * Get the active timezone for the current user, session, or default.
     */
    function user_timezone(): string
    {
        $user = Auth::user();
        if ($user && ! empty($user->timezone)) {
            return (string) $user->timezone;
        }

        $cookieName = Config::get('user-timezone.cookie_name', 'user_timezone');
        $cookieTz = Request::cookie($cookieName) ?? Cookie::get($cookieName);
        if (! empty($cookieTz)) {
            return (string) urldecode($cookieTz);
        }

        if (Session::has('user_timezone') && ! empty(Session::get('user_timezone'))) {
            return (string) Session::get('user_timezone');
        }

        return (string) Config::get('user-timezone.default', 'Asia/Kolkata');
    }
}
