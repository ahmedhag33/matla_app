<?php

namespace App\Listeners\Workspace;

use App\Events\Workspace\NotifyUpdateTaskStatus;
use App\Models\Tasks;
use App\Models\WorkspaceNotification;

class NotifyUpdateTaskStatusListener
{
    /**
     * Handle the event.
     */
    public function handle(NotifyUpdateTaskStatus $event): void
    {
        WorkspaceNotification::create([
            'code' => $event->code,
            'member_id' => $event->member_id,
            'workspace_id' => current_workspace()->id,
            'notification_type' => Tasks::class,
            'notification_id' => $event->task_id,
            'title' => __('Task Updated'),
            'message' => __('Task Updated By') . ' ' . $event->updated_by,
            'data' => [
                'url' => workspaceURL($event->workspace_slug, ['tasks', '?task_slug=' . $event->slug]),
                'photo' => asset('public/img/list-check-solid.png'), // You can set the member's photo URL here if available
            ],
        ]);
    }
}
