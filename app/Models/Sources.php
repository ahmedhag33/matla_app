<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sources extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sources';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'sourceable_id',
        'sourceable_type',
        'title',
        'url',
        'description',
        'external_id',
    ];
    /**
     * Get the parent sourceable model (news, topics, researchs).
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function sourceable()
    {
        return $this->morphTo();
    }
}
