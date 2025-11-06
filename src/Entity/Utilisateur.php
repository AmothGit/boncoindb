<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
class Utilisateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    private ?string $prenom = null;

    #[ORM\Column(length: 100)]
    private ?string $adresse = null;

    #[ORM\Column(length: 100)]
    private ?string $email = null;

    #[ORM\Column(length: 100)]
    private ?string $password = null;

    /**
     * @var Collection<int, annonce>
     */
    #[ORM\OneToMany(targetEntity: annonce::class, mappedBy: 'utilisateur')]
    private Collection $annonce;

    /**
     * @var Collection<int, annonce>
     */
    #[ORM\OneToMany(targetEntity: annonce::class, mappedBy: 'utilisateur_auth')]
    private Collection $annonce_link;

    public function __construct()
    {
        $this->annonce = new ArrayCollection();
        $this->annonce_link = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @return Collection<int, annonce>
     */
    public function getAnnonce(): Collection
    {
        return $this->annonce;
    }

    public function addAnnonce(annonce $annonce): static
    {
        if (!$this->annonce->contains($annonce)) {
            $this->annonce->add($annonce);
            $annonce->setUtilisateur($this);
        }

        return $this;
    }

    public function removeAnnonce(annonce $annonce): static
    {
        if ($this->annonce->removeElement($annonce)) {
            // set the owning side to null (unless already changed)
            if ($annonce->getUtilisateur() === $this) {
                $annonce->setUtilisateur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, annonce>
     */
    public function getAnnonceLink(): Collection
    {
        return $this->annonce_link;
    }

    public function addAnnonceLink(annonce $annonceLink): static
    {
        if (!$this->annonce_link->contains($annonceLink)) {
            $this->annonce_link->add($annonceLink);
            $annonceLink->setUtilisateurAuth($this);
        }

        return $this;
    }

    public function removeAnnonceLink(annonce $annonceLink): static
    {
        if ($this->annonce_link->removeElement($annonceLink)) {
            // set the owning side to null (unless already changed)
            if ($annonceLink->getUtilisateurAuth() === $this) {
                $annonceLink->setUtilisateurAuth(null);
            }
        }

        return $this;
    }
}
