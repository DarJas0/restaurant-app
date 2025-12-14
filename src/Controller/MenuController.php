<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MenuController extends AbstractController
{
    #[Route('/', name: 'app_menu')]
    public function index(ProductRepository $productRepository): Response
    {
        $products = $productRepository->findBy([], ['category' => 'DESC', 'name' => 'ASC'] ) ;

        return $this->render('menu/index.html.twig', [
            'products' => $products,
        ]);
    }
}
