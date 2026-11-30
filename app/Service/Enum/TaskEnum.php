<?php

namespace App\Service\Enum;

enum TaskEnum: string
{
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';
    /**
     * Get an array of all task enum values.
     *
     * @return array
     */
    public static function toArray()
    {
        return array_map(fn(self $case) => $case->value, self::cases());
    }
    /**
     * Get the label for the task status.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => __('Pending'),
            self::IN_PROGRESS => __('In Progress'),
            self::COMPLETED => __('Completed'),
        };
    }
    /**
     * Get the color for the task status.
     *
     * @return string
     */
    public function color(): string
    {
        return match ($this) {
            self::PENDING => '#F7813B',
            self::IN_PROGRESS => '#397BC1',
            self::COMPLETED => '#07224F',
        };
    }
    public function icon()
    {
        return match ($this) {
            self::PENDING => '<i class="fas fa-clock mr-1"></i>', // Replace with actual icon class or path
            self::IN_PROGRESS => '<i class="fas fa-spinner mr-1"></i>', // Replace with actual icon class or path
            self::COMPLETED => '<i class="fas fa-eye mr-1"></i>', // Replace with actual icon class or path
        };
    }

    /** Get the array for select input.
     *
     * @return array
     */
    public static function toSelectArray(): array
    {
        return array_column(self::options(), 'label', 'status');
    }
    /**
     * Get the array of options for the task enum.
     *
     * @return array
     */
    public static function options(): array
    {
        return array_map(
            fn(self $case) => [
                'status' => $case->value,
                'label' => $case->label(),
                'color' => $case->color(),
                'icon' => $case->icon()
            ],
            self::cases()
        );
    }
}
