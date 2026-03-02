<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Article1;
use App\Repository\Article1Repository;
use App\Repository\CategoryRepository;
use Doctrine\Persistence\ManagerRegistry;

final class BlogController extends AbstractController
{
    #[Route("/blog", name: "app_blog")]
    public function index(Request $request, Article1Repository $repo, CategoryRepository $categoryRepo): Response
    {
        $categoryId = $request->query->getInt('category') ?: null;
        $articles = $categoryId ? $repo->search('', $categoryId) : $repo->findAll();

        return $this->render('blog/index.html.twig', [
            'articles' => $articles,
            'categories' => $categoryRepo->findAll(),
            'selectedCategory' => $categoryId,
        ]);
    }
    // #[Route("/", name: "home")]
    // public function home()
    // {
    //     return $this->render("blog/home.html.twig");
    // }
    // #[Route("/blog/{id}", name: "blog_show")]
    // public function show(int $id)
    // {
    //     return $this->render("blog/show.html.twig", parameters: ["id" => $id]);
    // }
    #[Route('/blog/search', name: 'blog_search')]
    public function search(Request $request, Article1Repository $repo, CategoryRepository $categoryRepo): Response
    {
        $q = $request->query->get('q', '');
        $categoryId = $request->query->getInt('category') ?: null;
        $articles = ($q || $categoryId) ? $repo->search($q, $categoryId) : [];

        return $this->render('blog/search.html.twig', [
            'articles' => $articles,
            'q' => $q,
            'categories' => $categoryRepo->findAll(),
            'selectedCategory' => $categoryId,
        ]);
    }

    #[Route('/blog/{id}', name: 'blog_show')]
    public function show($id, Article1Repository $repo)
    {
    $article = $repo->find($id);

    return $this->render('blog/show.html.twig',['article'=>$article]);
    }
    public function new(Request $request, EntityManagerInterface $entityManager):
    Response
    {
    // 1. Créer une nouvelle instance d'Article
    $article = new Article1();
    // 2. Créer le formulaire avec l'entité vide
    $form = $this->createForm(ArticleType::class, $article);
    // 3. Lier les données POST au formulaire
    $form->handleRequest($request);
    // 4. Vérifier si le formulaire est soumis et valide
    if ($form->isSubmitted() && $form->isValid()) {
    // 6. Persister l'entité en BDD
    $entityManager->persist($article);
    $entityManager->flush();
    // 7. Message flash de succès
    $this->addFlash('success', 'Article créé avec succès !');
    // 8. Rediriger vers la page de l'article
    return $this->redirectToRoute('blog_show', ['id' => $article->getId()]);
    }
    // 9. Afficher le formulaire (GET ou erreurs de validation)
    return $this->render('blog/new.html.twig', ['form' => $form->createView(),]);
    }
}
