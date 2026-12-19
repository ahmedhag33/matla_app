<?php

namespace App\Providers;

use App\Models\News;
use App\Models\Researchs;
use App\Models\Tasks;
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
            new Tasks()->getTable() => Tasks::class,
            new News()->getTable() => News::class,
            new Topics()->getTable() => Topics::class,
            new Researchs()->getTable() => Researchs::class,
        ]);
    }
}
