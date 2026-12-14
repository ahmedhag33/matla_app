<?php

namespace App\Http\Controllers\Workspace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Workspace\NewsRequest;
use App\Service\Base\JsonAPIMessages;
use App\Service\Enum\HttpStatusCode;
use App\Service\Workspace\Files\NewsStorageFilesServices;
use App\Service\Workspace\News\ContentService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NewsController extends Controller
{
    use JsonAPIMessages;
    /**
     * The news storage files service instance.
     */
    protected NewsStorageFilesServices $newsStorageFilesServices;
    /**
     * The content service instance.
     */
    protected ContentService $contentService;
    /**
     * Create a new controller instance.
     *
     * @param NewsStorageFilesServices $newsStorageFilesServices
     * @param ContentService $contentService
     * @return void
     */
    public function __construct(NewsStorageFilesServices $newsStorageFilesServices, ContentService $contentService)
    {
        $this->newsStorageFilesServices = $newsStorageFilesServices;
        // Initialize the content service
        $this->contentService = $contentService;
    }
    /**
     * Display a listing of the news.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $data = $this->contentService->getDetails();

        if ($data instanceof \Illuminate\Http\JsonResponse) {
            return $data;
        }
        // Pass the content details to the view
        return view('workspace.news.index', $data);
    }
    /**
     * Display a listing of all news items.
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
     * Show the form for uploading a news file.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \InvalidArgumentException
     * @throws \Exception
     */
    public function uploadFile(Request $request)
    {
        try {
            return $this->newsStorageFilesServices->store($request);
        } catch (\InvalidArgumentException $e) {
            return $this->errorException($e->getCode(), $e->getMessage());
        } catch (\Exception $e) {
            logger()->error($e->getMessage());
            // Log the error and return a JSON response with an error message
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, __('An error occurred while uploading the news file.'));
        }
    }
    /**
     * Delete a news file.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \InvalidArgumentException
     */
    public function deleteFile(Request $request)
    {
        try {
            return $this->newsStorageFilesServices->destroy($request);
        } catch (\InvalidArgumentException $e) {
            return $this->errorException($e->getCode(), $e->getMessage());
        } catch (\Exception $e) {
            logger()->error($e->getMessage());
            // Log the error and return a JSON response with an error message
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, __('An error occurred while deleting the news file.'));
        }
    }
    /**
     * Validate a specific step of the news form.
     *
     * @param NewsRequest $request
     * @return \Illuminate\Http\JsonResponse|string
     * @throws \Exception|HttpResponseException
     */
    public function validateStep(NewsRequest $request)
    {
        try {
            return $this->returnData(['step' => (int) $request->route('newsStep'), 'data' => $request->validated()]);
        } catch (HttpResponseException $e) {
            return $e->getResponse();
        } catch (\Exception $e) {
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, $e->getMessage());
        }
    }
    /**
     * Create or update a news item.
     *
     * @param NewsRequest $request
     * @return \Illuminate\Http\JsonResponse|string|void
     * @throws \Exception|HttpResponseException
     */
    public function createOrUpdate(NewsRequest $request)
    {
        try {
            return $this->contentService->createOrUpdate($request);
        } catch (HttpResponseException $e) {
            return $e->getResponse();
        } catch (\Exception $e) {
            Log::channel('app')->error($e->getMessage(), ['line' => $e->getLine(), 'file' => $e->getFile(), 'trace' => $e->getTraceAsString(), 'message' => $e->getMessage()]);
            // Log the error and return a JSON response with an error message
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, __('An error occurred while creating or updating the news item.'));
        }
    }
    /**
     * Delete a news item.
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
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, __('An error occurred while deleting the news item.'));
        }
    }
    /**
     * Get a news item by its ID.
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
            return $this->errorException(HttpStatusCode::INTERNAL_SERVER_ERROR->value, __('An error occurred while retrieving the news item.'));
        }
    }
}
