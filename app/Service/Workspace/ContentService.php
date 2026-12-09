<?php

namespace App\Service\Workspace;

use App\Http\Requests\Workspace\NewsRequest;

abstract class ContentService
{
    /**
     * Get the model class name.
     *
     * @return string
     */
    abstract protected function getModel(): string;
    /**
     * Create or update the content.
     *
     * @param NewsRequest $request
     * @throws \Exception
     */
    public function createOrUpdate(NewsRequest $request)
    {
        throw new \Exception('Method not implemented.');
    }
}
