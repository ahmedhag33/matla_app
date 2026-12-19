<?php

namespace App\Providers;

use App\Models\Episode;
use App\Models\Member;
use App\Models\News;
use App\Models\Program;
use App\Models\Researchs;
use App\Models\Segments;
use App\Models\Tasks;
use App\Models\Topics;
use App\Models\Workspace;
use App\Models\WorkspaceInvitations;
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
            new Workspace()->getTable() => Workspace::class,
            new Member()->getTable() => Member::class,
            new WorkspaceInvitations()->getTable() => WorkspaceInvitations::class,
            new Program()->getTable() => Program::class,
            new Episode()->getTable() => Episode::class,
            new Segments()->getTable() => Segments::class,
            new Tasks()->getTable() => Tasks::class,
            new News()->getTable() => News::class,
            new Topics()->getTable() => Topics::class,
            new Researchs()->getTable() => Researchs::class,
        ]);
    }
}
