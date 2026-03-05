<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

use App\Entity\Task;
use App\Repository\TaskRepository;
use Doctrine\ORM\EntityManagerInterface;

use Symfony\Component\Messenger\MessageBusInterface;
use App\Message\ProcessTaskMessage;

final class QueueController extends AbstractController
{
    #[Route('/', name: 'queue_index')]
    public function index(Request $req, TaskRepository $rep, EntityManagerInterface $em, MessageBusInterface $bus): Response
    {


        if($req->request->has('add_task')){
            // Ajouter la tache
            $task = new Task();
            $task->setStatus(0);

            $rand = rand(5, 30);
            $task->setDuration($rand);

            $em->persist($task);
            $em->flush();

            $bus->dispatch(new ProcessTaskMessage($task->getId(), $rand));

            return $this->redirectToRoute('queue_index');
        }
        

        return $this->render('queue/index.html.twig', [
            'controller_name' => 'QueueController',
            'tasks' =>  $rep->findAll()
        ]);
    }
}
