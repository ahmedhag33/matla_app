<?php

namespace App\Service\Workspace\Topics;

use App\Models\Topics;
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
        return Topics::class;
    }
    /**
     * Get the route name for the content.
     *
     * @return string
     */
    protected function getRouteName(): string
    {
        return 'workspace.' . new $this->model()->getTable() . '.index'; // Replace with the actual route name
    }
}
