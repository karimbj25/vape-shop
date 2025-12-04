<?php

namespace App\Controller\Admin;

use App\Entity\Stock;
use App\Form\StockType;
use App\Repository\StockRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/stock')]
class StockController extends AbstractController
{
    #[Route('/', name: 'admin_stock_index')]
    public function index(StockRepository $stockRepository): Response
    {
        $stocks = $stockRepository->findAll();

        return $this->render('admin/stock/index.html.twig', [
            'stocks' => $stocks,
            'stockForm' => null,
        ]);
    }

    #[Route('/new', name: 'admin_stock_new')]
    public function new(Request $request, EntityManagerInterface $em, StockRepository $stockRepository): Response
    {
        $stock = new Stock();
        $form = $this->createForm(StockType::class, $stock);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($stock);
            $em->flush();

            $this->addFlash('success', 'Ligne de stock créée.');

            return $this->redirectToRoute('admin_stock_index');
        }

        $stocks = $stockRepository->findAll();

        return $this->render('admin/stock/index.html.twig', [
            'stocks' => $stocks,
            'stockForm' => $form->createView(),
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_stock_edit')]
    public function edit(Stock $stock, Request $request, EntityManagerInterface $em, StockRepository $stockRepository): Response
    {
        $form = $this->createForm(StockType::class, $stock);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Ligne de stock mise à jour.');

            return $this->redirectToRoute('admin_stock_index');
        }

        $stocks = $stockRepository->findAll();

        return $this->render('admin/stock/index.html.twig', [
            'stocks' => $stocks,
            'stockForm' => $form->createView(),
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_stock_delete', methods: ['POST'])]
    public function delete(Stock $stock, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete_stock_'.$stock->getId(), $request->request->get('_token'))) {
            $em->remove($stock);
            $em->flush();
            $this->addFlash('success', 'Ligne de stock supprimée.');
        }

        return $this->redirectToRoute('admin_stock_index');
    }
}

