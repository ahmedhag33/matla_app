<?php

namespace App\Providers;

use App\Models\News;
use App\Models\Researchs;
use App\Models\Topics;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class MorphServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Relation::enforceMorphMap([
            'news' => News::class,
            'topics' => Topics::class,
            'researchs' => Researchs::class,
        ]);
    }
}
