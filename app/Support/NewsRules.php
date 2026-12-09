<?php

namespace App\Support;

class NewsRules implements RulesInterface
{
    /**
     * Get the validation rules for a specific step.
     *
     * @param int $step
     * @return array
     */
    public static function step(int $step): array
    {
        return match ($step) {
            1 => [
                'title' => ['required', 'string', 'max:255'],
                'summary' => ['required', 'string'],
                'content' => ['required', 'string'],
                'image_path' => ['nullable', 'string', 'image', 'mimes:jpeg,png,jpg,gif,svg'],
            ],
            2 => [
                'sources' => ['required', 'array'],
                'sources.*.title' => ['required', 'string'],
            ],
            3 => [
                'image_attachment' => ['nullable', 'array'],
                'image_attachment.*' => ['nullable', 'string', 'image', 'mimes:jpeg,png,jpg,gif,svg'],
            ],
            default => [],
        };
    }
    /**
     * Get all the validation rules.
     *
     * @return array
     */
    public static function all(): array
    {
        return array_merge(self::step(1), self::step(2), self::step(3));
    }
    /**
     * Get the custom validation messages.
     *
     * @return array
     */
    public static function messages(): array
    {
        return [
            'title.required' => __('The title field is required.'),
            'summary.required' => __('The summary field is required.'),
            'summary.string' => __('The summary must be a string.'),
            'content.required' => __('The content field is required.'),
            'content.string' => __('The content must be a string.'),
            'image_path.image' => __('The image must be an image.'),
            'image_path.mimes' => __('The image must be a file of type: jpeg, png, jpg, gif, svg.'),
            'sources.required' => __('The sources field is required.'),
            'sources.*.title.required' => __('The source title field is required.'),
            'sources.*.title.string' => __('The source title must be a string.'),
        ];
    }
}
