<?php

namespace App\Support;

use Illuminate\Validation\Rule;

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
                'table' => ['required', 'string', Rule::in(['news', 'topics', 'researchs'])],
                'task_id' => [
                    'required',
                    'string',
                    Rule::exists('tasks', 'id')
                        ->where(function ($query) {
                                $query->whereNull('content_id')
                                ->orWhere(function ($query) {
                                    $query->where('content_id', request()->input('id'))
                                    ->where('content_type', request()->input('table'));
                                });
                            })
                ],
                'title' => ['required', 'string', 'max:255'],
                'summary' => ['required', 'string'],
                'content' => ['required', 'string'],
                'image_path' => ['nullable', 'string'],
            ],
            2 => [
                'sources' => ['required', 'array'],
                'sources.*.title' => ['required', 'string'],
            ],
            3 => [
                'image_attachment' => ['nullable', 'array'],
                'image_attachment.*' => ['nullable', 'string'],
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
            'task_id.required' => __('The task field is required.'),
            'task_id.string' => __('The task must be a string.'),
            'task_id.exists' => __('The selected task is invalid.'),
            'table.required' => __('The table field is required.'),
            'table.string' => __('The table must be a string.'),
            'table.in' => __('The selected table is invalid.'),
            'image_path.image' => __('The image must be an image.'),
            'image_path.mimes' => __('The image must be a file of type: jpeg, png, jpg, gif, svg.'),
            'sources.required' => __('The sources field is required.'),
            'sources.*.title.required' => __('The source title field is required.'),
            'sources.*.title.string' => __('The source title must be a string.'),
        ];
    }
}
