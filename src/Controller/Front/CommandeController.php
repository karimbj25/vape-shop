<?php

namespace App\Controller\Front;

use App\Entity\Commande;
use App\Form\CheckoutType;
use App\Repository\CommandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/commande')]
class CommandeController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private CommandeRepository $commandeRepository
    ) {}

    private function generateReference(): string
    {
        $date = (new \DateTimeImmutable())->format('YmdHis');
        $rand = random_int(1000, 9999);

        return sprintf('CMD-%s-%d', $date, $rand);
    }

    #[Route('/checkout', name: 'commande_checkout')]
    public function checkout(
        Request $request,
        SessionInterface $session
    ): Response {
        /*
         * 🔁 Version indépendante du binôme 4 :
         * On ne dépend pas encore d'une entité Panier.
         * On mettra la vraie logique du panier quand la branche
         * "feature/panier-lignecommande" sera mergée.
         */

        $panier = null;      // pour le template (affichera "Panier introuvable")
        $total  = 0.0;       // total provisoire

        $form = $this->createForm(CheckoutType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            $commande = new Commande();
            $commande
                ->setReference($this->generateReference())
                ->setClientNom($data['clientNom'])
                ->setClientEmail($data['clientEmail'])
                ->setClientTelephone($data['clientTelephone'] ?? null)
                ->setAdresseLivraison($data['adresseLivraison'])
                ->setTotal($total); // 🔥 à mettre à jour plus tard avec le vrai panier
            ;

            $this->em->persist($commande);
            $this->em->flush();

            // Plus tard : vider le panier ici quand binôme 4 sera intégré

            $this->addFlash('success', 'Votre commande a été enregistrée. Réf : '.$commande->getReference());

            return $this->redirectToRoute('commande_historique');
        }

        return $this->render('front/commande/checkout.html.twig', [
            'checkoutForm' => $form->createView(),
            'panier'       => $panier,
        ]);
    }

    #[Route('/historique', name: 'commande_historique')]
    public function historique(): Response
    {
        // Pour l’instant : toutes les commandes
        $commandes = $this->commandeRepository->findBy([], ['createdAt' => 'DESC']);

        return $this->render('front/commande/historique.html.twig', [
            'commandes' => $commandes,
        ]);
    }
}
