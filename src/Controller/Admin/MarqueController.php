<?php

namespace App\Controller\Admin;

use App\Entity\Marque;
use App\Form\MarqueType;
use App\Repository\MarqueRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/marque')]
class MarqueController extends AbstractController
{
    #[Route('/', name: 'admin_marque_index')]
    public function index(MarqueRepository $marqueRepository): Response
    {
        $marques = $marqueRepository->findAll();

        return $this->render('admin/marque/index.html.twig', [
            'marques' => $marques,
        ]);
    }

    #[Route('/new', name: 'admin_marque_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $marque = new Marque();
        $form = $this->createForm(MarqueType::class, $marque);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($marque);
            $em->flush();

            $this->addFlash('success', 'Marque ajoutée avec succès.');

            return $this->redirectToRoute('admin_marque_index');
        }

        return $this->render('admin/marque/form.html.twig', [
            'marqueForm' => $form->createView(),
            'title' => 'Ajouter une marque',
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_marque_edit')]
    public function edit(Marque $marque, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(MarqueType::class, $marque);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Marque modifiée.');

            return $this->redirectToRoute('admin_marque_index');
        }

        return $this->render('admin/marque/form.html.twig', [
            'marqueForm' => $form->createView(),
            'title' => 'Modifier la marque',
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_marque_delete', methods: ['POST'])]
    public function delete(Marque $marque, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete_marque_'.$marque->getId(), $request->request->get('_token'))) {
            $em->remove($marque);
            $em->flush();
            $this->addFlash('success', 'Marque supprimée.');
        }

        return $this->redirectToRoute('admin_marque_index');
    }
}

