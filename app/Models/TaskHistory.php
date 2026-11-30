<?php

namespace App\Models;

use App\Service\Enum\TaskEnum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class TaskHistory extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'task_histories';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['task_id', 'status'];
    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['status_formatted'];
    /**
     * Get the task that owns the history.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function task()
    {
        return $this->belongsTo(Tasks::class, 'task_id');
    }
    /**
     * Interact with the status attribute.
     *
     * @return Attribute
     */
    public function statusFormatted(): Attribute
    {
        return Attribute::make(
            get: fn() => match ($this->status) {
                TaskEnum::PENDING->value => $this->span('warning', __('Pending')),
                TaskEnum::IN_PROGRESS->value => $this->span('primary', __('In Progress')),
                TaskEnum::COMPLETED->value => $this->span('success', __('Completed')),
            },
        );
    }
}
