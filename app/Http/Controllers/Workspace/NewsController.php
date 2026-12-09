<?php

namespace App\Http\Controllers\Workspace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Workspace\NewsRequest;
use App\Service\Base\JsonAPIMessages;
use App\Service\Enum\HttpStatusCode;
use App\Service\Workspace\Files\NewsStorageFilesServices;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    use JsonAPIMessages;
    /**
     * The news storage files service instance.
     */
    protected NewsStorageFilesServices $newsStorageFilesServices;
    /**
     * Create a new controller instance.
     *
     * @param NewsStorageFilesServices $newsStorageFilesServices
     */
    public function __construct(NewsStorageFilesServices $newsStorageFilesServices)
    {
        $this->newsStorageFilesServices = $newsStorageFilesServices;
    }
    /**
     * Display a listing of the news.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('workspace.news.index');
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
}
