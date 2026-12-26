<?php

namespace Naif\Soundcloud;

use Laravel\Nova\Fields\Field;
use Laravel\Nova\Http\Requests\NovaRequest;
use Naif\Soundcloud\Rules\ValidSoundcloudTrack;

class Soundcloud extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'soundcloud';

    /**
     * Get the validation rules for this field.
     *
     * The track format check is always added, on top of the rules given to ->rules(),
     * ->creationRules() and ->updateRules(). Empty values are only rejected when the
     * field is "required".
     */
    public function getRules(NovaRequest $request): array
    {
        $rules = parent::getRules($request);

        foreach ($rules as $attribute => $attributeRules) {
            $rules[$attribute] = array_merge(
                static::normalizeRules($attributeRules),
                [new ValidSoundcloudTrack],
            );
        }

        return $rules;
    }

    /**
     * Turn the rules given for one attribute into an array of rules.
     */
    protected static function normalizeRules(mixed $rules): array
    {
        if ($rules === null || $rules === '') {
            return [];
        }

        if (is_string($rules)) {
            // "required|max:255" style; a regex rule may itself contain "|".
            return preg_match('/^(not_)?regex:/', $rules) === 1 ? [$rules] : explode('|', $rules);
        }

        return is_array($rules) ? $rules : [$rules];
    }
}
