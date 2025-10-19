<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;//CRUD AV
use App\Repository\UserRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;//CRUD AV
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/user', name: 'app_user')]
    public function index(): Response
    {
        return $this->render('user/index.html.twig', [
            'controller_name' => 'UserController',
        ]);
    }

    //CRUD AJOUTER

    #[Route('/addUser', name: 'addUser')]
    public function addUser(ManagerRegistry $mr, Request $req): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($req);
        if($form->isSubmitted()){
            $em=$mr->getManager();
            $em->persist($user);
            $em->flush();
            return $this->redirectToRoute('list_user');
        }
        return $this->render('user/new.html.twig', [
            'formUser' => $form->createView()
        ]);
    }


    //UPDATE

    #[Route('/updateUser/{id}', name: 'updateUser')]
    public function updateUser(ManagerRegistry $mr,$id, UserRepository $repo, Request $req): Response {
        $user = $repo->find($id);
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($req);
        if($form->isSubmitted()){
            $em=$mr->getManager();
            $em->flush();
            return $this->redirectToRoute('list_user');
        }
        return $this->render('user/edit.html.twig', [
            'formUser' => $form->createView()
        ]);
    }

    //DELITE

    #[Route('/removeUser/{id}', name: 'removeUser')]
    public function removeUser(ManagerRegistry $mr,$id, UserRepository $repo): Response {
        $user = $repo->find($id);
        $em=$mr->getManager();
        $em->remove($user);
        $em->flush();
        return $this->redirectToRoute('list_user');

    }

    //AFFICHAGE 
    #[Route('/users', name: 'list_user')]
    public function listUser(UserRepository $repo): Response
{
        $users = $repo->findAll();

        return $this->render('user/listUser.html.twig', [
        'users' => $users,
    ]);
}

//methode show opt


#[Route('/user/{id}', name: 'show_user')]
public function showUser(User $user = null): Response
{
    // Si aucun user trouvé (mauvais id)
    if (!$user) {
        throw $this->createNotFoundException("Utilisateur introuvable");
    }

    // Afficher le template de détail
    return $this->render('user/show.html.twig', [
        'user' => $user,
    ]);
}

// CRUD AVANCE




#[Route('/user/new', name: 'user_new', methods: ['GET','POST'])]
    public function new(Request $request, ManagerRegistry $mr): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $mr->getManager();
            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Utilisateur créé avec succès.');
            return $this->redirectToRoute('list_user');
        }

        return $this->render('user/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/user/{id}/edit', name: 'user_edit', requirements: ['id' => '\d+'], methods: ['GET','POST'])]
    public function edit(User $user, Request $request, ManagerRegistry $mr): Response
    {
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $mr->getManager()->flush();

            $this->addFlash('success', 'Utilisateur mis à jour.');
            return $this->redirectToRoute('list_user');
        }

        return $this->render('user/edit.html.twig', [
            'form' => $form->createView(),
            'user' => $user,
        ]);
    }
}