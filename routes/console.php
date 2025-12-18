<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Notification;
use App\Models\Task;
use Illuminate\Support\Facades\Log;

use App\Events\NotificationEvent;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $tasks=Task::where('status', '!=', 'Done')  
            ->where('due_at', '>=', now())
            ->where('due_at', '<=', now()->addDay())
            ->get();
    //Nao havia transaction para isto
    foreach($tasks as $task){
        if($task->assignee_id){
            $notification=Notification::create([
                'receiver_id' => $task->assignee_id,
                'title' => 'Tarefa próxima do prazo',
                'message_' => "A tarefa '{$task->name}' está próxima do prazo e ainda não foi concluída.",
            ]);
            if($notification){
                event(new NotificationEvent($notification));
                Log::info("Due task notification sent for task: {$task->name}");

            }
        }
    }
})->everyDay();

