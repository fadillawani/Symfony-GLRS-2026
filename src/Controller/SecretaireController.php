<?php


namespace App\Controller;

use App\Entity\Demande;
use App\Entity\Enum\StatutDemande;
use App\Repository\DemandeRepository; // <-- ajouté
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SecretaireController extends AbstractController
{
    #[Route('/secretaire/valide', name: 'secretaire_demandes')]
    public function list(DemandeRepository $demandeRepo): Response
    {
        // Récupérer toutes les demandes
        $demandes = $demandeRepo->findAll();

        return $this->render('secretaire/demandes.html.twig', [
            'demandes' => $demandes,
        ]);
    }

    #[Route('/secretaire/demande/{id}/valider', name: 'demande_valider')]
    public function valider(Demande $demande, EntityManagerInterface $em): Response
    {
        $demande->setStatutDemande(StatutDemande::VALIDEE);
        $em->flush();

        $this->addFlash('success', 'La demande a été validée.');
        return $this->redirectToRoute('secretaire_demandes');
    }

    #[Route('/secretaire/demande/{id}/refuser', name: 'demande_refuser')]
    public function refuser(Demande $demande, EntityManagerInterface $em): Response
    {
        $demande->setStatutDemande(StatutDemande::REFUSEE);
        $em->flush();

        $this->addFlash('danger', 'La demande a été refusée.');
        return $this->redirectToRoute('secretaire_demandes');
    }
}
