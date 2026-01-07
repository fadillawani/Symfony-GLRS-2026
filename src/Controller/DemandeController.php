<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request; // si non déjà importé
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\PatientRepository;
use App\Entity\Demande;
use App\Form\DemandeType;
use App\Entity\Enum\StatutDemande;

final class DemandeController extends AbstractController
{
   #[Route('/demande/new', name: 'demande_new')]
public function new(
    Request $request,
    EntityManagerInterface $em,
    PatientRepository $patientRepo
): Response {
    $demande = new Demande();

    // Simulation du patient
    $patient = $patientRepo->find(1);
    $demande->setPatient($patient);
    $demande->setStatutDemande(StatutDemande::EN_ATTENTE);

    $form = $this->createForm(DemandeType::class, $demande);
    $form->handleRequest($request);

    $successMessage = null; // variable pour le message

    if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($demande);
        $em->flush();

        $successMessage = "Votre demande a été envoyée avec succès !";

        // Optionnel : réinitialiser le formulaire
        $demande = new Demande();
        $form = $this->createForm(DemandeType::class, $demande);
    }

    return $this->render('demande/new.html.twig', [
        'form' => $form->createView(),
        'successMessage' => $successMessage,
    ]);
}

}