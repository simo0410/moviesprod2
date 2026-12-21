<?php

namespace App\Entity;

use App\Repository\DirectorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity(repositoryClass: DirectorRepository::class)]
#[ORM\Table(name:'directors')]
#[UniqueEntity(fields: ['firstname', 'lastname'], message: 'Ce réalisateur existe déjà !')]
class Director
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 60)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire !')]
    #[Assert\Length(max: 60, maxMessage: 'Le prénom ne peut pas dépasser {{ limit }} caractères !')]
    private ?string $firstname = null;
    
    #[Assert\NotBlank(message: 'Le nom est obligatoire !')]
    #[Assert\Length(max: 60, maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères !')]
    #[ORM\Column(length: 60)]
    private ?string $lastname = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: 'La date de naissance est obligatoire !')]
    #[Assert\LessThan('today', message: 'La date de naissance doit être dans le passé !')]
    private ?\DateTime $birthDate = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'La nationalité est obligatoire !')]
    #[Assert\Length(max: 255, maxMessage: 'La nationalité ne peut pas dépasser {{ limit }} caractères !')]
    private ?string $nationality = null;

    /**
     * @var Collection<int, Film>
     */
    #[ORM\OneToMany(targetEntity: Film::class, mappedBy: 'director')]
    private Collection $films;

    public function __construct()
    {
        $this->films = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getBirthDate(): ?\DateTime
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTime $birthDate): static
    {
        $this->birthDate = $birthDate;

        return $this;
    }

    public function getNationality(): ?string
    {
        return $this->nationality;
    }

    public function setNationality(string $nationality): static
    {
        $this->nationality = $nationality;

        return $this;
    }

    public function __toString(): string {
        return "{$this->firstname} {$this->lastname}";
    }

    /**
     * @return Collection<int, Film>
     */
    public function getFilms(): Collection
    {
        return $this->films;
    }

    public function addFilm(Film $film): static
    {
        if (!$this->films->contains($film)) {
            $this->films->add($film);
            $film->setDirector($this);
        }

        return $this;
    }

    public function removeFilm(Film $film): static
    {
        if ($this->films->removeElement($film)) {
            // set the owning side to null (unless already changed)
            if ($film->getDirector() === $this) {
                $film->setDirector(null);
            }
        }

        return $this;
    }
}
