<?php

namespace App\Http\Middleware\Workspace;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class CheckWorkspaceStroageExit
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $dir = null): Response
    {
        $baseDir = 'public/' . current_workspace()->slug;
        // Determine the full directory path based on the optional $dir parameter
        $fullDir = (!is_null($dir)) ? $baseDir . '/' . $dir : $baseDir;
        // Check if the workspace directory exists, if not create it
        if (!Storage::exists($fullDir)) {
            // Create the workspace directory if it doesn't exist
            Storage::makeDirectory($fullDir);
        }
        return $next($request);
    }
}
