<?php

namespace App\Models;

use App\Models\Member;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'news';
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
        'create_by',
        'update_by',
        'published_at',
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
        static::creating(function ($news) {
            // Set the create_by field to the currently authenticated member's ID if available
            if (auth()->guard('members')->check()) {
                $news->create_by = auth()->guard('members')->user()->id;
            }
            // Set the workspace_id field to the current workspace's ID
            $news->workspace_id = current_workspace()->id;
        });
        // Automatically set the update_by field
        static::updating(function ($news) {
            if (auth()->guard('members')->check()) {
                $news->update_by = auth()->guard('members')->user()->id;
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
     * Get the author of the news.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function author()
    {
        return $this->belongsTo(Member::class, 'create_by');
    }
    /**
     * Get the updater of the news.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function updater()
    {
        return $this->belongsTo(Member::class, 'update_by');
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
}
