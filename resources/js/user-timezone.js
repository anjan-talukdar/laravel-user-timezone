/**
 * Automatically detects the client's browser timezone via Intl.DateTimeFormat
 * and stores it in the 'user_timezone' cookie for backend resolution.
 */
(function () {
    if (typeof window === 'undefined' || typeof document === 'undefined') {
        return;
    }

    try {
        if (!document.cookie.includes('user_timezone=')) {
            const tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
            if (tz) {
                document.cookie = "user_timezone=" + encodeURIComponent(tz) + ";path=/;max-age=31536000;SameSite=Lax";
            }
        }
    } catch (e) {
        // Fallback silently if Intl or cookies are restricted
    }
})();
