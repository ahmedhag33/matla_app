<?php

namespace App\Models;

use App\Service\Database\LogsActivity;
use App\Service\Enum\Crud;
use App\Service\Enum\NewsStatus;
use App\Service\Layouts\GenralStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Researchs extends Model
{
    use GenralStatus, LogsActivity;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'researchs';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'workspace_id',
        'title',
        'summary',
        'content',
        'image_path',
        'image_attachment',
        'status',
        'created_by',
        'updated_by',
        'published_at',
    ];
    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'created_at_formatted',
        'updated_at_formatted',
        'published_at_formatted',
        'status_to_string'
    ];
    /**
     * Get a custom description for an activity log entry.
     *
     * Default hook that returns null, meaning no custom description.
     * Override it in a model to return a readable message for a given
     * action (e.g. "created", "updated", "deleted").
     *
     * @param  string  $action  The action being logged.
     * @return string|null      The description, or null to use none.
     */
    protected function getActivityDescription(string $action): ?string
    {
        return match ($action) {
            Crud::CREATE->value => __('New Research Created'),
            Crud::UPDATE->value => __('Research Updated'),
            Crud::DELETE->value => __('Research Deleted'),
            default => null,
        };
    }
    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        parent::booted();
        // Automatically set the create_by and update_by fields
        static::creating(function ($research) {
            // Set the created_by field to the currently authenticated member's ID if available
            if (auth()->guard('members')->check()) {
                $research->created_by = auth()->guard('members')->user()->id;
            }
            // Set the workspace_id field to the current workspace's ID
            $research->workspace_id = current_workspace()->id;
        });
        // Automatically set the update_by field
        static::updating(function ($research) {
            if (auth()->guard('members')->check()) {
                $research->updated_by = auth()->guard('members')->user()->id;
            }
        });
    }
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'image_attachment' => 'array',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    /**
     * Get the author of the research.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function author()
    {
        return $this->belongsTo(Member::class, 'created_by');
    }
    /**
     * Get the updater of the research.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function updater()
    {
        return $this->belongsTo(Member::class, 'updated_by');
    }
    /**
     * Get the task associated with the research.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne
     */
    public function task()
    {
        return $this->morphOne(Tasks::class, 'content');
    }
    /**
     * Get the sources associated with the research.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function sources()
    {
        return $this->morphMany(Sources::class, 'sourceable');
    }
    /**
     * Get the created_at attribute value.
     *
     * @return Attribute
     */
    public function createdAtFormatted(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->created_at->locale('ar')->translatedFormat('l j F Y')
                . '  ' . timeFormat($this->created_at),
        );
    }
    /**
     * Get the updated_at attribute value.
     *
     * @return Attribute
     */
    public function updatedAtFormatted(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->updated_at->locale('ar')->translatedFormat('l j F Y')
                . '  ' . timeFormat($this->updated_at),
        );
    }
    /**
     * Get the published_at attribute value.
     *
     * @return Attribute
     */
    public function publishedAtFormatted(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->published_at->locale('ar')->translatedFormat('l j F Y')
                . '  ' . timeFormat($this->published_at),
        );
    }
    /**
     * Interact with the status attribute.
     *
     * @return Attribute
     */
    public function statusToString(): Attribute
    {
        return Attribute::make(
            get: fn() => match ($this->status) {
                NewsStatus::IN_REVIEW->value => $this->span('warning', __('in_review')),
                NewsStatus::APPROVED->value => $this->span('success', __('approved')),
                NewsStatus::EDITED->value => $this->span('info', __('edited')),
                NewsStatus::PUBLISHED->value => $this->span('primary', __('published')),
                NewsStatus::ARCHIVED->value => $this->span('secondary', __('archived')),
                default => $this->status,
            },
        );
    }
}
