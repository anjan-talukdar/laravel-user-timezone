<?php

namespace AnjanTalukdar\UserTimezone\Traits;

use DateTimeInterface;
use Illuminate\Support\Carbon;

trait HasUserTimezone
{
    /**
     * Convert a DateTime to a Carbon instance set to the user's active timezone.
     *
     * @param  mixed  $value
     * @return \Illuminate\Support\Carbon
     */
    protected function asDateTime($value)
    {
        $datetime = parent::asDateTime($value);

        if ($datetime instanceof Carbon) {
            return $datetime->copy()->setTimezone(\user_timezone());
        }

        return $datetime;
    }

    /**
     * Prepare a date for database storage by converting it back to standard UTC / app timezone.
     *
     * @param  mixed  $value
     * @return string|null
     */
    public function fromDateTime($value)
    {
        $empty = parent::asDateTime($value);

        if ($empty instanceof Carbon) {
            $dbTimezone = config('app.timezone', 'UTC');
            return $empty->copy()->setTimezone($dbTimezone)->format($this->getDateFormat());
        }

        return parent::fromDateTime($value);
    }

    /**
     * Prepare a date for array / JSON serialization in the user's active timezone.
     *
     * @param  \DateTimeInterface  $date
     * @return string
     */
    protected function serializeDate(DateTimeInterface $date)
    {
        $carbon = Carbon::instance($date)->setTimezone(\user_timezone());
        
        return $carbon->toISOString();
    }

    /**
     * Format a date attribute explicitly in the user's active timezone.
     *
     * @param  string  $key
     * @param  string  $format
     * @return string|null
     */
    public function formatUserDate(string $key, string $format = 'Y-m-d H:i:s'): ?string
    {
        $value = $this->getAttribute($key);

        if (empty($value)) {
            return null;
        }

        $datetime = $value instanceof Carbon ? $value : $this->asDateTime($value);

        return $datetime ? $datetime->setTimezone(\user_timezone())->format($format) : null;
    }
}
