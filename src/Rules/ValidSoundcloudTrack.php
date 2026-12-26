<?php

namespace Naif\Soundcloud\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * A SoundCloud track the player can embed: the "user/track_title" part of the
 * SoundCloud link (longer paths such as "user/sets/playlist" or "user/track/s-token"
 * too), or the whole link as the share button or the browser gives it.
 *
 * Keep in step with resources/js/playerUrl.js, which turns every accepted value
 * into https://soundcloud.com/<path>.
 */
class ValidSoundcloudTrack implements ValidationRule
{
    /**
     * The characters allowed in a link's ?query and #fragment: URL characters only,
     * so no whitespace, quotes or angle brackets.
     */
    private const URL_CHARS = '[A-Za-z0-9._!$&()*+,;=:@/?%\~-]';

    /**
     * An optional http(s)://soundcloud.com/, www.soundcloud.com/ or m.soundcloud.com/ (any case),
     * then at least two path segments made of letters, digits, "-" and "_", then an optional
     * ?query and #fragment. on.soundcloud.com short links and other hosts are not accepted.
     */
    public const PATTERN = '~^(?:https?://(?:www\.|m\.)?soundcloud\.com/)?'
        .'[A-Za-z0-9_-]+(?:/[A-Za-z0-9_-]+)+'
        .'(?:\?'.self::URL_CHARS.'*)?(?:#'.self::URL_CHARS.'*)?\z~i';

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
     * Determine whether the value is a SoundCloud track path or link.
     */
    public static function passes(mixed $value): bool
    {
        return is_string($value) && preg_match(self::PATTERN, $value) === 1;
    }
}
