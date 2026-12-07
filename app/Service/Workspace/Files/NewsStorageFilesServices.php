<?php

namespace App\Service\Workspace\Files;

class NewsStorageFilesServices extends StorageFilesServices
{
    /**
     * Directory for storing files
     *
     * @var string The directory path for storing files
     */
    protected string $dir = 'news';
}
