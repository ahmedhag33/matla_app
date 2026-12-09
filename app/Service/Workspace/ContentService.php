<?php

namespace App\Service\Workspace;

use App\Http\Requests\Workspace\NewsRequest;

abstract class ContentService
{
    /**
     * The model class name.
     *
     * @var string
     */
    protected string $model;
    /**
     * ContentService constructor.
     * Initializes the model property with the class name of the model.
     * Sets the model property to the class name returned by getModel().
     *
     * @return void
     */
    public function __construct()
    {
        $this->model = $this->getModel();
    }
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
