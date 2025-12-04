<?php

namespace App\Controller\Front;

use App\Entity\Produit;
use App\Repository\CategorieRepository;
use App\Repository\ProduitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/', name: 'front_')]
class ProduitController extends AbstractController
{
    #[Route('/boutique', name: 'produit_index')]
    public function index(
        Request $request,
        ProduitRepository $produitRepo,
        CategorieRepository $categorieRepo
    ): Response {
        $categorieId = $request->query->get('categorie');
        $search      = $request->query->get('q');

        $qb = $produitRepo->createQueryBuilder('p')
            ->leftJoin('p.categorie', 'c')
            ->addSelect('c');

        if ($categorieId) {
            $qb->andWhere('c.id = :cid')->setParameter('cid', $categorieId);
        }

        if ($search) {
            $qb->andWhere('p.nom LIKE :q OR p.description LIKE :q')
                ->setParameter('q', '%'.$search.'%');
        }

        $qb->orderBy('p.id', 'DESC');

        $produits    = $qb->getQuery()->getResult();
        $categories  = $categorieRepo->findAll();

        return $this->render('front/produit/index.html.twig', [
            'produits'   => $produits,
            'categories' => $categories,
            'search'     => $search,
        ]);
    }

    #[Route('/produit/{id}', name: 'produit_show')]
    public function show(Produit $produit): Response
    {
        return $this->render('front/produit/show.html.twig', [
            'produit' => $produit,
        ]);
    }
}
