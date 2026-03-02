<?php

namespace App\Controller;

use App\Entity\Article1;
use App\Form\Article1Type;
use App\Repository\Article1Repository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/article1')]
final class Article1Controller extends AbstractController
{
    #[Route(name: 'app_article1_index', methods: ['GET'])]
    public function index(Article1Repository $article1Repository): Response
    {
        return $this->render('article1/index.html.twig', [
            'article1s' => $article1Repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_article1_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $article1 = new Article1();
        $form = $this->createForm(Article1Type::class, $article1);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($article1);
            $entityManager->flush();

            return $this->redirectToRoute('app_article1_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('article1/new.html.twig', [
            'article1' => $article1,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_article1_show', methods: ['GET'])]
    public function show(Article1 $article1): Response
    {
        return $this->render('article1/show.html.twig', [
            'article1' => $article1,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_article1_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Article1 $article1, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(Article1Type::class, $article1);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_article1_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('article1/edit.html.twig', [
            'article1' => $article1,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_article1_delete', methods: ['POST'])]
    public function delete(Request $request, Article1 $article1, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$article1->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($article1);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_article1_index', [], Response::HTTP_SEE_OTHER);
    }
}
