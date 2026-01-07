<?php

namespace App\Entity;

use App\Entity\Enum\Prestation;
use App\Entity\Enum\Specialite;
use App\Entity\Enum\StatutDemande;
use App\Repository\DemandeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DemandeRepository::class)]
class Demande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(enumType: Specialite::class)]
    private ?Specialite $specialite = null;

    #[ORM\Column(enumType: Prestation::class)]
    private ?Prestation $Prestation = null;

    #[ORM\Column(enumType: StatutDemande::class)]
    private ?StatutDemande $StatutDemande = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $date = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $motif = null;

    #[ORM\ManyToOne(inversedBy: 'demandes')]
    private ?Patient $patient = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSpecialite(): ?Specialite
    {
        return $this->specialite;
    }

    public function setSpecialite(Specialite $specialite): static
    {
        $this->specialite = $specialite;

        return $this;
    }

    public function getPrestation(): ?Prestation
    {
        return $this->Prestation;
    }

    public function setPrestation(Prestation $Prestation): static
    {
        $this->Prestation = $Prestation;

        return $this;
    }

    public function getStatutDemande(): ?StatutDemande
    {
        return $this->StatutDemande;
    }

    public function setStatutDemande(StatutDemande $StatutDemande): static
    {
        $this->StatutDemande = $StatutDemande;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function setMotif(string $motif): static
    {
        $this->motif = $motif;

        return $this;
    }

    public function getPatient(): ?Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient): static
    {
        $this->patient = $patient;

        return $this;
    }
}
