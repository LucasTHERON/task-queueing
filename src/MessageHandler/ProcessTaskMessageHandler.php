<?php

namespace App\MessageHandler;

use App\Message\ProcessTaskMessage;
use App\Entity\Task;
use Doctrine\ORM\EntityManagerInterface;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class ProcessTaskMessageHandler
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    public function __invoke(ProcessTaskMessage $message)
    {
        sleep($message->getDuration());

        $task = $this->em
            ->getRepository(Task::class)
            ->find($message->getTaskId());

        if (!$task) {
            return;
        }

        $task->setStatus(1);
        $this->em->flush();
    }
}