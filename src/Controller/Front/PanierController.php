<?php

namespace App\Controller\Front;

use App\Entity\LigneCommande;
use App\Entity\Panier;
use App\Form\PanierAddType;
use App\Repository\PanierRepository;
use App\Repository\ProduitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/panier')]
class PanierController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private PanierRepository $panierRepository
    ) {}

    private function getOrCreatePanier(SessionInterface $session): Panier
    {
        $panierId = $session->get('panier_id');

        if ($panierId) {
            $panier = $this->panierRepository->find($panierId);
            if ($panier) {
                return $panier;
            }
        }

        $panier = new Panier();

        // Option : si user connecté
        if ($this->getUser()) {
            $panier->setUser($this->getUser());
        }

        $this->em->persist($panier);
        $this->em->flush();

        $session->set('panier_id', $panier->getId());

        return $panier;
    }

    #[Route('/', name: 'app_panier')]
    public function index(SessionInterface $session): Response
    {
        $panier = null;
        $panierId = $session->get('panier_id');

        if ($panierId) {
            $panier = $this->panierRepository->find($panierId);
        }

        return $this->render('front/panier/index.html.twig', [
            'panier' => $panier,
        ]);
    }

    #[Route('/add/{id}', name: 'panier_add', methods: ['GET', 'POST'])]
    public function add(
        int $id,
        Request $request,
        ProduitRepository $produitRepository,
        SessionInterface $session
    ): Response {
        $produit = $produitRepository->find($id);

        if (!$produit) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        $panier = $this->getOrCreatePanier($session);

        // Petite logique: formulaire quantité ou ?qty= dans l’URL
        $form = $this->createForm(PanierAddType::class);
        $form->handleRequest($request);

        $quantite = 1;
        if ($form->isSubmitted() && $form->isValid()) {
            $quantite = $form->get('quantite')->getData() ?: 1;
        } elseif ($request->query->getInt('qty') > 0) {
            $quantite = $request->query->getInt('qty');
        }

        // Vérifier si la ligne existe déjà
        $ligneExistante = null;
        foreach ($panier->getLignes() as $ligne) {
            if ($ligne->getProduit() === $produit) {
                $ligneExistante = $ligne;
                break;
            }
        }

        if ($ligneExistante) {
            $ligneExistante->setQuantite($ligneExistante->getQuantite() + $quantite);
        } else {
            $ligne = new LigneCommande();
            $ligne->setPanier($panier);
            $ligne->setProduit($produit);
            $ligne->setPrixUnitaire($produit->getPrix()); // nécessite getPrix() dans Produit
            $ligne->setQuantite($quantite);

            $this->em->persist($ligne);
            $panier->addLigne($ligne);
        }

        $panier->setUpdatedAt(new \DateTimeImmutable());
        $this->em->flush();

        $this->addFlash('success', 'Produit ajouté au panier.');

        return $this->redirectToRoute('app_panier');
    }

    #[Route('/remove/{id}', name: 'panier_remove', methods: ['POST'])]
    public function remove(
        LigneCommande $ligne,
        SessionInterface $session
    ): Response {
        $panierId = $session->get('panier_id');

        if (!$panierId || $ligne->getPanier()?->getId() !== $panierId) {
            throw $this->createAccessDeniedException();
        }

        $panier = $ligne->getPanier();

        $this->em->remove($ligne);
        $this->em->flush();

        if ($panier) {
            $panier->setUpdatedAt(new \DateTimeImmutable());
            $this->em->flush();
        }

        $this->addFlash('success', 'Ligne supprimée du panier.');

        return $this->redirectToRoute('app_panier');
    }

    #[Route('/clear', name: 'panier_clear', methods: ['POST'])]
    public function clear(SessionInterface $session): Response
    {
        $panierId = $session->get('panier_id');

        if ($panierId) {
            $panier = $this->panierRepository->find($panierId);
            if ($panier) {
                foreach ($panier->getLignes() as $ligne) {
                    $this->em->remove($ligne);
                }
                $this->em->flush();
            }
        }

        $session->remove('panier_id');
        $this->addFlash('success', 'Panier vidé.');

        return $this->redirectToRoute('app_panier');
    }
}
