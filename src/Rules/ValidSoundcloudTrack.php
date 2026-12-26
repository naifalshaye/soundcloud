<?php

namespace Naif\Soundcloud\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * A SoundCloud track the player can embed: the "user/track_title" part of the
 * SoundCloud link (longer paths such as "user/sets/playlist" or "user/track/s-token"
 * too), or the whole link starting with https://soundcloud.com/.
 */
class ValidSoundcloudTrack implements ValidationRule
{
    /**
     * An optional https://soundcloud.com/ followed by at least two path segments made of
     * letters, digits, "-" and "_". No query string (?...), fragment (#...) or other host.
     */
    public const PATTERN = '~^(?:https://soundcloud\.com/)?[A-Za-z0-9_-]+(?:/[A-Za-z0-9_-]+)+\z~i';

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Empty input (null after ConvertEmptyStringsToNull) is left to "required" / "nullable".
        if ($value === null || $value === '') {
            return;
        }

        if (! static::passes($value)) {
            $fail('The :attribute field must be a SoundCloud track like user/track_title or https://soundcloud.com/user/track_title.')->translate();
        }
    }

    /**
     * Determine whether the value is a SoundCloud track path or https://soundcloud.com/ link.
     */
    public static function passes(mixed $value): bool
    {
        return is_string($value) && preg_match(self::PATTERN, $value) === 1;
    }
}
