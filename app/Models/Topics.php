<?php

namespace App\Models;

use App\Service\Enum\Crud;
use App\Service\Enum\NewsStatus;
use App\Service\Layouts\GenralStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use App\Service\Database\LogsActivity;

class Topics extends Model
{
    use GenralStatus, LogsActivity;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'topics';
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
        'status_to_string',
        'image_path_to_url',
        'image_attachment_to_url'
    ];
    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        parent::booted();
        // Automatically set the create_by and update_by fields
        static::creating(function ($topic) {
            // Generate a slug from the title
            $topic->slug = uniqid();
            // Set the created_by field to the currently authenticated member's ID if available
            if (auth()->guard('member')->check()) {
                $topic->created_by = auth()->guard('member')->user()->id;
            }
            // Set the workspace_id field to the current workspace's ID
            $topic->workspace_id = current_workspace()->id;
        });
        // Automatically set the update_by field
        static::updating(function ($topic) {
            if (auth()->guard('member')->check()) {
                $topic->updated_by = auth()->guard('member')->user()->id;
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
            Crud::CREATE->value => __('New Topic Created'),
            Crud::UPDATE->value => __('Topic Updated'),
            Crud::DELETE->value => __('Topic Deleted'),
            default => null,
        };
    }
    /**
     * Get the author of the topic.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function author()
    {
        return $this->belongsTo(Member::class, 'created_by');
    }
    /**
     * Get the updater of the topic.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function updater()
    {
        return $this->belongsTo(Member::class, 'updated_by');
    }
    /**
     * Get the task associated with the topic.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne
     */
    public function task()
    {
        return $this->morphOne(Tasks::class, 'content');
    }
    /**
     * Get the sources associated with the topic.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function sources()
    {
        return $this->morphMany(Sources::class, 'sourceable');
    }
    /**
     * Scope a query to only include news created by the currently authenticated member.
     *
     * @param  Builder $query
     * @return Builder
     */
    public function scopeIsCreatedBy(Builder $query)
    {
        return $query->where('created_by', auth()->guard('member')->user()->id)
            ->orWhere('updated_by', auth()->guard('member')->user()->id);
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
            get: fn() => $this->published_at ? $this->published_at->locale('ar')->translatedFormat('l j F Y')
                . '  ' . timeFormat($this->published_at) : null,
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
    /**
     * Interact with the imagePathToUrl attribute.
     *
     * @return Attribute
     */
    public function imagePathToUrl(): Attribute
    {
        return Attribute::make(
            get: fn() => asset(
                'storage/app/public/' . current_workspace()->slug . '/' . new self()->getTable() . '/' .
                ($this->image_path ?: 'default.jpg')
            )
        );
    }
    /**
     * Interact with the image_attachment attribute.
     *
     * @return Attribute
     */
    public function imageAttachmentToUrl(): Attribute
    {
        return Attribute::make(get: function () {
            $data = [];
            // Convert each image attachment path to a full storage path
            foreach ($this->image_attachment as $key => $value) {
                $data[$key] = asset(
                    'storage/app/public/' . current_workspace()->slug . '/' . new self()->getTable() . '/' .
                    ($value ?: 'default.jpg')
                );
            }
            // Return the array of full storage paths for image attachments
            return $data;
        });
    }
}
