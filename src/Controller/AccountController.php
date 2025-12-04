<?php
namespace App\Controller;

use App\Entity\Adresse;
use App\Form\AdresseType;
use App\Repository\AdresseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[IsGranted('ROLE_USER')]
class AccountController extends AbstractController
{
    #[Route('/compte', name: 'app_account')]
    public function profile(): Response
    {
        return $this->render('account/profile.html.twig', [
            'user' => $this->getUser(),
        ]);
    }

    #[Route('/compte/adresses', name: 'app_account_adresses')]
    public function adresses(AdresseRepository $adresseRepository): Response
    {
        $user = $this->getUser();

        $adresses = $adresseRepository->findBy(['user' => $user]);

        return $this->render('account/adresses.html.twig', [
            'adresses' => $adresses,
        ]);
    }

    #[Route('/compte/adresses/nouvelle', name: 'app_account_adresse_new')]
    public function newAdresse(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $adresse = new Adresse();
        $form = $this->createForm(AdresseType::class, $adresse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $adresse->setUser($this->getUser());
            $em->persist($adresse);
            $em->flush();

            $this->addFlash('success', 'Adresse ajoutée avec succès.');

            return $this->redirectToRoute('app_account_adresses');
        }

        return $this->render('account/adresse_form.html.twig', [
            'adresseForm' => $form->createView(),
            'title' => 'Nouvelle adresse',
        ]);
    }

    #[Route('/compte/adresses/{id}/modifier', name: 'app_account_adresse_edit')]
    public function editAdresse(
        Adresse $adresse,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        // Sécurité simple : vérifier que l’adresse appartient à l’utilisateur connecté
        if ($adresse->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(AdresseType::class, $adresse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Adresse mise à jour.');

            return $this->redirectToRoute('app_account_adresses');
        }

        return $this->render('account/adresse_form.html.twig', [
            'adresseForm' => $form->createView(),
            'title' => 'Modifier l’adresse',
        ]);
    }

    #[Route('/compte/adresses/{id}/supprimer', name: 'app_account_adresse_delete', methods: ['POST'])]
    public function deleteAdresse(
        Adresse $adresse,
        Request $request,
        EntityManagerInterface $em
    ): Response {
        if ($adresse->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete_adresse_'.$adresse->getId(), $request->request->get('_token'))) {
            $em->remove($adresse);
            $em->flush();
            $this->addFlash('success', 'Adresse supprimée.');
        }

        return $this->redirectToRoute('app_account_adresses');
    }
}

