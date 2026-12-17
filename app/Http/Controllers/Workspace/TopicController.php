<?php

namespace App\Http\Controllers\Workspace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Workspace\TopicsRequest;
use App\Service\Base\JsonAPIMessages;
use App\Service\Enum\HttpStatusCode;
use App\Service\Workspace\Files\TopicsStorageFilesServices;
use App\Service\Workspace\Topics\ContentService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TopicController extends Controller
{
    use JsonAPIMessages;
    /**
     * The topics storage files service instance.
     */
    protected TopicsStorageFilesServices $topicsStorageFilesServices;
    /**
     * The content service instance.
     */
    protected ContentService $contentService;
    /**
     * Create a new controller instance.
     *
     * @param TopicsStorageFilesServices $topicsStorageFilesServices
     * @param ContentService $contentService
     * @return void
     */
    public function __construct(TopicsStorageFilesServices $topicsStorageFilesServices, ContentService $contentService)
    {
        $this->topicsStorageFilesServices = $topicsStorageFilesServices;
        // Initialize the content service
        $this->contentService = $contentService;
    }
    /**
     * Display a listing of the topics.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = $this->contentService->getDetails();
        // If the request is an AJAX request, return the rendered content view
        if ($data instanceof \Illuminate\Http\JsonResponse) {
            return $data;
        }
        // Pass the content details to the view
        return view('workspace.topics.index', $data);
    }
    /**
     * Display a listing of all topics.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function all(Request $request)
    {
        try {
            return $this->contentService->all($request);
        } catch (\Exception $e) {
            Log::channel('app')->error($e->getMessage(), ['line' => $e->getLine(), 'file' => $e->getFile(), 'trace' => $e->getTraceAsString(), 'message' => $e->getMessage()]);
            // Log the error and return a JSON response with an error message
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, __('An error occurred while fetching the news list.'));
        }
    }
    /**
     * Show the form for uploading a topic file.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \InvalidArgumentException
     * @throws \Exception
     */
    public function uploadFile(Request $request)
    {
        try {
            return $this->topicsStorageFilesServices->store($request);
        } catch (\InvalidArgumentException $e) {
            return $this->errorException($e->getCode(), $e->getMessage());
        } catch (\Exception $e) {
            logger()->error($e->getMessage());
            // Log the error and return a JSON response with an error message
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, __('An error occurred while uploading the topic file.'));
        }
    }
    /**
     * Delete a topic file.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \InvalidArgumentException
     */
    public function deleteFile(Request $request)
    {
        try {
            return $this->topicsStorageFilesServices->destroy($request);
        } catch (\InvalidArgumentException $e) {
            return $this->errorException($e->getCode(), $e->getMessage());
        } catch (\Exception $e) {
            logger()->error($e->getMessage());
            // Log the error and return a JSON response with an error message
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, __('An error occurred while deleting the topic file.'));
        }
    }
    /**
     * Validate a specific step of the topic form.
     *
     * @param TopicsRequest $request
     * @return \Illuminate\Http\JsonResponse|string
     * @throws \Exception|HttpResponseException
     */
    public function validateStep(TopicsRequest $request)
    {
        try {
            return $this->returnData(['step' => (int) $request->route('topicsStep'), 'data' => $request->validated()]);
        } catch (HttpResponseException $e) {
            return $e->getResponse();
        } catch (\Exception $e) {
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, $e->getMessage());
        }
    }
    /**
     * Create or update a topic item.
     *
     * @param TopicsRequest $request
     * @return \Illuminate\Http\JsonResponse|string|void
     * @throws \Exception|HttpResponseException
     */
    public function createOrUpdate(TopicsRequest $request)
    {
        try {
            return $this->contentService->createOrUpdate($request);
        } catch (HttpResponseException $e) {
            return $e->getResponse();
        } catch (\Exception $e) {
            Log::channel('app')->error($e->getMessage(), ['line' => $e->getLine(), 'file' => $e->getFile(), 'trace' => $e->getTraceAsString(), 'message' => $e->getMessage()]);
            // Log the error and return a JSON response with an error message
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, __('An error occurred while creating or updating the topic item.'));
        }
    }
    /**
     * Delete a topic item.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function delete(Request $request)
    {
        try {
            return $this->contentService->delete($request);
        } catch (\Exception $e) {
            Log::channel('app')->error($e->getMessage(), ['line' => $e->getLine(), 'file' => $e->getFile(), 'trace' => $e->getTraceAsString(), 'message' => $e->getMessage()]);
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, __('An error occurred while deleting the topic item.'));
        }
    }
    /**
     * Get a topic item by its ID.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function getbyId(Request $request)
    {
        try {
            return $this->contentService->getbyId($request);
        } catch (\Exception $e) {
            Log::channel('app')->error($e->getMessage(), ['line' => $e->getLine(), 'file' => $e->getFile(), 'trace' => $e->getTraceAsString(), 'message' => $e->getMessage()]);
            // Log the error and return a JSON response with an error message
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, __('An error occurred while retrieving the topic item.'));
        }
    }
}
