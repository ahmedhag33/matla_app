<?php

namespace App\Http\Middleware\Workspace;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectWithTaskTab
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->has('task_tab')) {
            $taskTab = $request->query('task_tab') ?? 'calendar';
            // Redirect to the workspace tasks index with the specified task tab
            return redirect(routeWorkspace('workspace.tasks.my-tasks', ['task_tab' => $taskTab]));
        }
        return $next($request);
    }
}
