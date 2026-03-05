<?php

namespace App\Message;

class ProcessTaskMessage
{
    private int $taskId;
    private int $duration;

    public function __construct(int $taskId, int $duration)
    {
        $this->taskId = $taskId;
        $this->duration = $duration;
    }

    public function getTaskId(): int
    {
        return $this->taskId;
    }

    public function getDuration(): int
    {
        return $this->duration;
    }
}