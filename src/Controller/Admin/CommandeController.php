<?php

namespace App\Controller\Admin;

use App\Entity\Commande;
use App\Repository\CommandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/commande')]
class CommandeController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private CommandeRepository $commandeRepository
    ) {}

    #[Route('/', name: 'admin_commande_index')]
    public function index(Request $request): Response
    {
        $statut = $request->query->get('statut');

        if ($statut) {
            $commandes = $this->commandeRepository->findBy(
                ['statut' => $statut],
                ['createdAt' => 'DESC']
            );
        } else {
            $commandes = $this->commandeRepository->findBy([], ['createdAt' => 'DESC']);
        }

        return $this->render('admin/commande/index.html.twig', [
            'commandes' => $commandes,
            'statutCourant' => $statut,
        ]);
    }

    #[Route('/{id}/statut', name: 'admin_commande_statut', methods: ['POST'])]
    public function changeStatut(Commande $commande, Request $request): Response
    {
        $newStatus = $request->request->get('statut');

        if (!\in_array($newStatus, [
            Commande::STATUT_EN_ATTENTE,
            Commande::STATUT_EN_PREPARATION,
            Commande::STATUT_EXPEDIEE,
            Commande::STATUT_LIVREE,
            Commande::STATUT_ANNULEE,
        ], true)) {
            $this->addFlash('danger', 'Statut invalide.');
            return $this->redirectToRoute('admin_commande_index');
        }

        $commande->setStatut($newStatus);
        $commande->setUpdatedAt(new \DateTimeImmutable());
        $this->em->flush();

        $this->addFlash('success', 'Statut de la commande mis à jour.');

        return $this->redirectToRoute('admin_commande_index');
    }
}
