<?php

declare(strict_types=1);

namespace App\Controller;

use App\Course\Handler\DefaultCourseHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/catalog', name: 'app_catalog_')]
class CatalogController extends AbstractController
{
    public function __construct(
        private readonly DefaultCourseHandler $courseHandler
    ) {
    }

    #[Route(path: '/{slug}', name: 'view')]
    public function show(string $slug): Response
    {
        // recuperer le cours
        $course = $this->courseHandler->getCourseBySlug($slug);


        if ($course == null) {
            throw $this->createNotFoundException('La page que vous demandez est introuvable.');
        }

        // form whitlist
        $formWishlist = $this->createForm(\App\Form\Type\AddToWishlistType::class);

        return $this->render('catalog/show.html.twig', [
            'course' => $course,
            'form' => $formWishlist,
        ]);
    }

    #[Route(path: '/all', name: 'all', priority: 1)]
    public function all(): Response
    {
        // recup les cours 
        $listeCours = $this->courseHandler->fetchAllCourses();

        return $this->render('catalog/index.html.twig', [
            'courses' => $listeCours,
        ]);
    }

    public function similarCourses(int $limit = 2): Response
    {
        // premier cours dispo
        $allCourses = $this->courseHandler->fetchAllCourses();
        $firstCourse = reset($allCourses);

        $similarCourses = $this->courseHandler->getSimilarCourses($firstCourse, $limit);

        return $this->render('catalog/similar_courses.html.twig', [
            'courses' => $similarCourses,
        ]);
    }
}

