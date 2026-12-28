<?php

namespace App\Entity;

use App\Repository\WorkshopRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WorkshopRepository::class)]
#[UniqueEntity(fields: ['code'], message: 'Ce code existe déjà !')]
#[ORM\Table(name:'workshops')]
class Workshop
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10, unique: true)]
    #[Assert\NotBlank(message: 'Le code est obligatoire !' )]
    #[Assert\Length(max: 10, maxMessage: 'Le code ne peut pas dépasser {{ limit }} caractères !')]
    private ?string $code = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire !' )]
    #[Assert\Length(max: 100, maxMessage: 'Le titre ne peut pas dépasser {{ limit }} caractères !')]
    private ?string $title = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La durée est obligatoire !')]
    #[Assert\Positive(message: 'La durée doit être positive !')]
    private ?int $duration = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Les places sont obligatoires !')]
    #[Assert\GreaterThanOrEqual(value: -1, message: 'Le nombre de place doit être -1 (illimité) ou plus! !')]
    private ?int $places = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'workshops')]
    private Collection $users;

    public function __construct()
    {
        $this->users = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDuration(): ?int
    {
        return $this->duration;
    }

    public function setDuration(?int $duration): static
    {
        $this->duration = $duration;

        return $this;
    }

    public function getPlaces(): ?int
    {
        return $this->places;
    }

    public function setPlaces(?int $places): static
    {
        $this->places = $places;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->addWorkshop($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            $user->removeWorkshop($this);
        }

        return $this;
    }
}
