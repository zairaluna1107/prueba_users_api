<?php

namespace App\Controller;

use App\Repository\TaskRepository;
use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;


// class ApiController extends AbstractController
// {
   
//     /**
//      * @Route("/api/tasks/{id_user}", name="api_tasks", methods={"GET"})
//      */
//     public function listHola(int $id_user,TaskRepository $taskRepository): JsonResponse
//     {
        

      

//         $tasks = $taskRepository->findBy(['id_user' => $id_user]);
        
       

//         $data = [];
//         foreach ($tasks as $task) {
//             $data[] = [
//                 'id' => $task->getId(),
//                 'description' => $task->getDescription(),
//                 'rate' => $task->getRate(),
//                 // Para evitar circular reference, solo incluimos el nombre o id del proyecto y usuario
//                 'project' => $task->getIdProject() ? $task->getIdProject()->getName() : null,
//                 'user' => $task->getIdUser() ? $task->getIdUser()->getName() : null,
//                 // 'project_rate' => $task->getIdProject() ? $task->getIdProject()->getRate() : null, // 
//             ];
//         }

//         return $this->json($data);
//     }
// }



class ApiController extends AbstractController
{
   
    /**
     * @Route("/api/projects/{id_user}", name="api_projects", methods={"GET"})
     */
    public function list(int $id_user, ProjectRepository $projectRepository): JsonResponse
    {
        //Obtener los proyectos del usuario
        $projects = $projectRepository->findBy(['user' => $id_user]);

        $response = [];

        foreach ($projects as $project) {

            //Construir las tareas manualmente para evitar circular reference
            $tasksArray = [];
            foreach ($project->getTasks() as $task) {
                $tasksArray[] = [
                    'id'          => $task->getId(),
                    'description' => $task->getDescription(),
                ];
            }

            //Agregar la estructura del proyecto
            $response[] = [
                'project_id'   => $project->getId(),
                'project_name' => $project->getName(),
                'rate'         => $project->getRate(),
                'tasks'        => $tasksArray,
            ];
        }

        return $this->json($response);
    }
}
