<?php

namespace App\Controller;

use App\Entity\Users;
use App\Form\UserformType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class HomeController extends AbstractController
{
    private $em;
    private $client;

    public function __construct(EntityManagerInterface $em, HttpClientInterface $client){
        $this->em =$em;
        $this->client = $client;
    }
    
    
    /**
        * @Route("/", name="crud_show")
    */
     
    public function show(): Response
    {
        $users = $this ->em->getRepository(Users::class)->findAll();

        // hacer el llamado a la API
        $response = $this->client->request('GET','http://127.0.0.1:8000/api/tasks');
        $tasks = $response-> toArray();

        return $this->render('home/index.html.twig', [
            'tasks'=> $tasks,
        ]);
    }

    /**
        * @Route("/crud/add", name="crud_add")
    */
     
    public function add(Request $request): Response
    {
        $user = new Users();
        $form = $this->createForm(UserformType::class, $user);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            try {
                $campos = $form->getData();
                $user->setName($campos->getName());
                $user->setEmail($campos->getEmail());

                $this->em->persist($user);
                $this->em->flush();
                return $this->redirectToRoute('crud_show');

            } catch (\Throwable $e) {
                return $this->redirectToRoute('crud_add');
            }
        }else{
             return $this->render('home/add.html.twig',[
            'form'=>$form->createView(),
            ]);
        }

       
    }
}
