<?php

namespace App\Service\Workspace\News;

use App\Models\News;
use App\Service\Workspace\ContentService as BaseContentService;

class ContentService extends BaseContentService
{
    /**
     * Get the model class name.
     *
     * @return string
     */
    protected function getModel(): string
    {
        return News::class;
    }
    /**
     * Get the route name for the content.
     *
     * @return string
     */
    protected function getRouteName(): string
    {
        return 'workspace.news.index'; // Replace with the actual route name
    }
}
