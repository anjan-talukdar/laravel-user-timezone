# Laravel User Timezone (`anjan-talukdar/laravel-user-timezone`)

A seamless, zero-config package for Laravel to automatically display timestamps and date columns in the user's local timezone.

## Features

- **Hierarchy-based Timezone Resolution**: Automatically detects timezone in order:
  1. Authenticated User DB Setting (`$user->timezone`)
  2. Browser Cookie (`user_timezone`) set via lightweight client script
  3. Session (`session('user_timezone')`)
  4. Configured default (`'Asia/Kolkata'`)
- **Single Unified Trait (`HasUserTimezone`)**:
  - Automatically handles standard timestamps (`created_at`, `updated_at`, `deleted_at`).
  - Automatically handles any attribute defined in `$casts` as `'datetime'`.
- **Database Persistence Safety**: Ensures dates are always stored in standard UTC/DB timezone in the database while presenting them in local timezone upon retrieval and serialization.

## Installation

Add to `composer.json`:

```json
"autoload": {
    "psr-4": {
        "AnjanTalukdar\\UserTimezone\\": "packages/anjan-talukdar/laravel-user-timezone/src/"
    }
}
```

Run migration to add `timezone` column to `users` table:

```bash
php artisan migrate
```

## Usage

### 1. Model Usage

Simply include the `HasUserTimezone` trait in your Eloquent models:

```php
use Illuminate\Database\Eloquent\Model;
use AnjanTalukdar\UserTimezone\Traits\HasUserTimezone;

class Post extends Model
{
    use HasUserTimezone;

    protected $casts = [
        'published_at' => 'datetime',
        'event_date' => 'datetime',
    ];
}
```

All timestamps (`created_at`, `updated_at`) as well as cast datetime columns (`published_at`, `event_date`) will automatically return Carbon instances set to the active user's timezone!

### 2. Frontend Browser Auto-Detection

Import the JS helper in your `resources/js/app.js`:

```javascript
import '../../packages/anjan-talukdar/laravel-user-timezone/resources/js/user-timezone.js';
```

### 3. Helper Function

Use `user_timezone()` anywhere in controllers, Blade templates, or services:

```php
$tz = user_timezone(); // returns e.g. "Asia/Kolkata" or "America/New_York"
```
