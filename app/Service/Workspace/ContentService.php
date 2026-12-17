<?php

namespace App\Service\Workspace;

use App\Models\Tasks;
use Illuminate\Http\Request;
use App\Service\Base\JsonAPIMessages;
use Illuminate\Support\Facades\Storage;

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
     * @param Request $request
     * @throws \Exception
     */
    public function createOrUpdate(Request $request)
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
            // Associate the news item with the specified task and update the content_id in the pivot table
            Tasks::where('id', $request->input('task_id'))
                ->where('content_type', $request->input('table'))
                ->update(['content_id' => $news->id]);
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
    public function getById(Request $request)
    {
        $id = $request->input('id');
        // Build the query to fetch the content by ID with its related sources and author
        $data = $this->model::with(['sources', 'author'])->findOrFail($id);
        // Return the response with the fetched content data
        return $this->returnData([
            'error' => false,
            'data' => $data
        ]);
    }
    /**
     * Delete the content based on the provided ID.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request)
    {
        $dir = new $this->model()->getTable();
        // Construct the full path for the content's storage directory
        $path = current_workspace()->slug . '/' . $dir;
        // Get the ID of the content to be deleted
        $id = $request->input('id');
        // Find the content by ID and delete it
        $content = $this->model::findOrFail($id);
        // Delete the content's image and attachments if they exist before deleting the content itself
        if ($content->image_path) {
            $imagePath = $path . '/' . $content->image_path;
            // Delete the image file if it exists
            Storage::disk('public')->delete($imagePath);
        }
        // Delete image attachments if they exist
        if ($content->image_attachment) {
            foreach ($content->image_attachment as $attachment) {
                Storage::disk('public')->delete($path . '/' . $attachment);
            }
        }
        // Delete associated sources before deleting the content
        $content->delete();
        // Delete associated sources before deleting the content
        $content->sources()->delete();
        // return the response after deletion
        return $this->returnData([
            'error' => false,
            'message' => 'Content deleted successfully.'
        ]);
    }
    /**
     * Get the details of the content based on the slug.
     *
     * @return array|\Illuminate\Http\JsonResponse
     */
    public function getDetails()
    {
        $table = new $this->model()->getTable();
        // Get all tasks associated with the current content type
        $task = Tasks::where('content_type', $table)->whereNull('content_id')->get();
        // Construct the string slug based on the table name
        $stringSlug = $table . '_slug';
        // Initialize the content variable
        $content = null;
        // Initialize the content slug variable
        $contentSlug = null;
        // If the request does not have the slug, throw an exception
        if (request()->has($stringSlug)) {
            $contentSlug = request()->input($stringSlug);
            // search for the content by slug
            $content = $this->model::with(['sources', 'author'])->where('slug', $contentSlug)->firstOrFail();
            // If the request is an AJAX request, return the rendered content view
            if (request()->ajax()) {
                return $this->returnData([
                    'contentRender' => view('workspace.' . $table . '.data', [
                        'data' => $content,
                        'slug' => $contentSlug,
                        'string_slug' => $stringSlug
                    ])->render()
                ]);
            }
        }
        // Return the content details including slug and string slug
        return [
            'error' => false,
            'data' => $content,
            'slug' => $contentSlug,
            'string_slug' => $stringSlug,
            'tasks' => $task,
            'table' => $table
        ];
    }
    /**
     * Get the list of all content items with optional filters, sorting, and pagination.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function all(Request $request)
    {
        $query = $this->model::with(['sources', 'author', 'task']);
        // Get the total count of the filtered results
        $counts = (clone $query)->count();
        // Sorting
        $sortableFields = [
            'title' => 'title',
            'created_at' => 'created_at',
        ];
        $sortOrder = $request->input('sort_order', 'desc');
        // Check if sorting is requested and the sort field is valid
        if ($request->filled('sort_by') && isset($sortableFields[$request->input('sort_by')])) {
            // Apply sorting based on the request parameters
            $sortBy = $sortableFields[$request->input('sort_by')];
            // Determine the sort order, defaulting to ascending if not specified
            $sortOrder = $request->input('sort_order', 'asc');
            // Apply the sorting to the query based on the determined sort field and order
            $query->orderBy($sortBy, $sortOrder);
        }
        // Pagination
        $pageIndex = max(1, (int) $request->input('pageIndex', 1));
        // Determine the page size for pagination
        $pageSize = min(
            100,
            max(1, (int) $request->input('pageSize', 10))
        );
        // Retrieve the paginated episodes based on the calculated page index and page size
        $news = $query
            ->skip(($pageIndex - 1) * $pageSize)
            ->take($pageSize)
            ->isCreatedBy()
            ->get();
        // Map the news items to the desired data structure
        $data = $news->map(function ($item) {
            return [
                'id' => $item->id,
                'slug' => $item->slug,
                'title' => $item->title,
                'image_path' => $item->image_path_to_url,
                'status' => $item->status_to_string,
                'created_at' => $item->created_at_formatted,
                'author' => $item->author ? $item->author->name : null,
                'task' => $item->task ? $item->task->title : null,
            ];
        });
        return $this->returnData([
            'error' => false,
            'data' => $data,
            'total' => $counts,
            'pageIndex' => $pageIndex,
            'pageSize' => $pageSize,
        ]);
    }
}
