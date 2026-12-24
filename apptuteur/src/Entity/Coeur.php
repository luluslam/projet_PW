<?php

namespace App\Entity;

use App\Repository\CoeurRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CoeurRepository::class)]

// Ajout du TP (contraintes)
#[ORM\UniqueConstraint(name: 'coeur_unique', columns: ['emetteur_id', 'destinataire_id'])]

class Coeur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]  // Contrainte sur 1ère colonne
    private ?profil $emetteur = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]  // Contrainte sur 2ème colonne
    private ?profil $destinataire = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateEnvoi = null;



    public function __construct()
    {
        $this->dateEnvoi = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmetteur(): ?profil
    {
        return $this->emetteur;
    }

    public function setEmetteur(?profil $emetteur): static
    {
        $this->emetteur = $emetteur;

        return $this;
    }

    public function getDestinataire(): ?profil
    {
        return $this->destinataire;
    }

    public function setDestinataire(?profil $destinataire): static
    {
        $this->destinataire = $destinataire;

        return $this;
    }

    public function getDateEnvoi(): ?\DateTimeImmutable
    {
        return $this->dateEnvoi;
    }

    public function setDateEnvoi(\DateTimeImmutable $dateEnvoi): static
    {
        $this->dateEnvoi = $dateEnvoi;

        return $this;
    }
}
