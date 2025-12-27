<?php

namespace App\Controller;

use App\Form\Type\ProductType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/product', name: 'app_product')]
    public function index(Request $request): Response
    {

        $form = $this->createForm(ProductType::class);

        // traitement du form
        $form->handleRequest($request);

        //verif soumission form
        $isSubmitted = $form->isSubmitted();
        $isValid = $form->isValid();

        if ($isSubmitted && $isValid) {
            // recup les data du form
            $data = $form->getData();
            $quantite = $data['quantity'];
            $couleur = $data['color'];


            dump($data);

           
            $this->addFlash('success', 'Produit ajouté au panier !');
        }

        // show la page avec form
        return $this->render('product/index.html.twig', [
            'form' => $form,
        ]);
    }
}
