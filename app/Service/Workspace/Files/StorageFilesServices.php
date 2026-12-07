<?php

namespace App\Service\Workspace\Files;

use App\Service\Base\JsonAPIMessages;
use App\Service\Enum\HttpStatusCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

abstract class StorageFilesServices
{
    use JsonAPIMessages;
    /**
     * Directory for storing files
     *
     * @var string The directory path for storing files
     */
    protected string $dir = '' {
        get {
            if (empty($this->dir)) {
                throw new \InvalidArgumentException("Directory is not set", HttpStatusCode::BAD_REQUEST->value);
            }
            return $this->dir;
        }
        set {
            $this->dir = $value;
        }
    }
    /**
     * Get the full base path for the storage directory
     *
     * @return string The full base path
     */
    protected function fullBasePath(): string
    {
        return current_workspace()->slug . '/' . $this->dir;
    }
    /**
     * Get the array of allowed file extensions
     *
     * @return array The allowed file extensions
     */
    protected function allowedToArray()
    {
        return ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
    }
    /**
     * Store a file in the storage directory
     *
     * @param Request $request The HTTP request containing the file to store
     * @return \Illuminate\Http\JsonResponse The stored file data
     * @throws \InvalidArgumentException If the full base path is not set
     */
    public function store(Request $request)
    {
        // Check if the full base path is set before storing the file
        if (empty($this->fullBasePath())) {
            throw new \InvalidArgumentException("Full base path is not set", HttpStatusCode::BAD_REQUEST->value);
        }
        // Get the uploaded file from the request
        $filename = $request->file('news_file');
        // Get the file extension in lowercase
        $ext = strtolower((string) $filename->extension());
        // Normalize the allowed file extensions
        $allowed = array_map(
            fn($item) => ltrim(strtolower(trim($item)), '.'), // ".JPG " → "jpg"
            $this->allowedToArray()
        );
        // Check if the file extension is allowed
        if (!in_array($ext, $allowed, true)) {
            throw new \InvalidArgumentException("File extension not allowed", HttpStatusCode::BAD_REQUEST->value);
        }
        // Initialize the storage disk for public files
        $disk = Storage::disk('public');
        // Store the file in the specified storage disk and path
        $path = $disk->putFile($this->fullBasePath(), $filename);
        // Return the file data after storing it
        return $this->returnData([
            'name' => basename($path),
            'size' => $disk->size($path),
            'url' => $disk->path($path),
        ]);
    }
    /**
     * Delete a file from the storage directory
     *
     * @param Request $request The HTTP request containing the file to delete
     * @return \Illuminate\Http\JsonResponse The deleted file data
     * @throws \InvalidArgumentException If the filename is not provided
     */
    public function destroy(Request $request)
    {
        $filename = $request->input('news_file');
        // Validate that the filename is provided in the request
        if (empty($filename)) {
            throw new \InvalidArgumentException("Filename is not provided", HttpStatusCode::BAD_REQUEST->value);
        }
        $disk = Storage::disk('public');
        // Construct the full path to the file in the storage disk
        $path = $this->fullBasePath() . '/' . $filename;
        // Check if the file exists before attempting to delete it
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
        // If the file does not exist, we can optionally throw an exception or simply continue
        return $this->returnData([
            'name' => $filename,
            'deleted' => true,
        ]);
    }
}
