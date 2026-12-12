<?php

namespace App\Service\Workspace;

use App\Http\Requests\Workspace\NewsRequest;
use App\Service\Base\JsonAPIMessages;

abstract class ContentService
{
    use JsonAPIMessages;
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
     * Get the route name for the content.
     *
     * @return string
     */
    abstract protected function getRouteName(): string;
    /**
     * Create or update the content.
     *
     * @param NewsRequest $request
     * @throws \Exception
     */
    public function createOrUpdate(NewsRequest $request)
    {
        $create = (object) runTransaction(function () use ($request) {
            // Create or update the news item based on the request data/ input
            $news = (object) $this->model::updateOrCreate(
                ['id' => $request->input('id')],
                [
                    'title' => $request->input('title'),
                    'summary' => $request->input('summary'),
                    'content' => $request->input('content'),
                    'image_path' => $request->input('image_path'),
                    'image_attachment' => $request->input('image_attachment', [])
                ]
            );
            // Delete existing sources before adding new ones
            $news->sources()->delete();
            // Add new sources if provided in the request
            if ($request->filled('sources')) {
                foreach ($request->input('sources') as $source) {
                    $news->sources()->create([
                        'title' => $source['title'],
                        'description' => $source['description'] ?? null,
                        'url' => $source['url'] ?? null
                    ]);
                }
            }
            // Return the news item after processing sources
            return $news;
        });
        // Return the response with the created or updated content's URL
        return $this->returnData([
            'error' => false,
            'message' => 'Content created or updated successfully.',
            'url' => routeWorkspace($this->getRouteName(), [new $this->model()->getTable() . '_slug' => $create->slug])
        ]);
    }
    /**
     * Get the details of the content based on the slug.
     *
     * @return array
     */
    public function getDetails()
    {
        $stringSlug = new $this->model()->getTable() . '_slug';
        // Initialize the content variable
        $content = null;
        // Initialize the content slug variable
        $contentSlug = null;
        // If the request does not have the slug, throw an exception
        if (request()->has($stringSlug)) {
            $contentSlug = request()->input($stringSlug);
            // search for the content by slug
            $content = $this->model::with(['sources','author'])->where('slug', $contentSlug)->firstOrFail();
        }
        // Return the content details including slug and string slug
        return [
            'error' => false,
            'data' => $content,
            'slug' => $contentSlug,
            'string_slug' => $stringSlug
        ];
    }
}
