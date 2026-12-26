<?php

namespace App\Entity;

use App\Repository\StudioRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: StudioRepository::class)]
#[ORM\Table(name:'studios')]
#[UniqueEntity(fields:['name'], message: 'Ce studio existe déjà !')]
class Studio
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

     #[ORM\Column(length: 60, unique: true)]
     #[Assert\NotBlank(message:'Le nom est obligatoire !')]
     #[Assert\Length(max: 60, maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères !')]
    private ?string $name = null;

    #[ORM\Column(length: 60)]
    #[Assert\notBlank(message:'Le pays est obligatoire !')]
    private ?string $country = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Range(min: 1888, max: 2030, notInRangeMessage: 'L\'année doit être entre {{ min }} et {{ max }} !')]
    private ?int $creationYear = null;

    /**
     * @var Collection<int, Film>
     */
    #[ORM\OneToMany(targetEntity: Film::class, mappedBy: 'studio')]
    private Collection $films;

    public function __construct()
    {
        $this->films = new ArrayCollection();
    }

   

    public function getId(): ?int
    {
        return $this->id;
    }

     public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function getCreationYear(): ?int
    {
        return $this->creationYear;
    }

    public function setCreationYear(?int $creationYear): static
    {
        $this->creationYear = $creationYear;

        return $this;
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
            $film->setStudio($this);
        }

        return $this;
    }

    public function removeFilm(Film $film): static
    {
        if ($this->films->removeElement($film)) {
            // set the owning side to null (unless already changed)
            if ($film->getStudio() === $this) {
                $film->setStudio(null);
            }
        }

        return $this;
    }

}
