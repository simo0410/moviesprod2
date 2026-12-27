<?php

namespace App\Entity;

use App\Repository\ScreeningRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ScreeningRepository::class)]
#[ORM\Table(name:'screenings')]
class Screening
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La date est obligatoire !')]
    private ?\DateTimeImmutable $startsAt = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'La salle est obligatoire !')]
    private ?string $room = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2)]
    #[Assert\NotNull(message: 'Le prix est obligatoire !')]
    #[Assert\Positive(message: 'Le prix doit être positif !')]
    private ?string $price = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Le nombre de places est obligatoire !')]
    #[Assert\PositiveOrZero(message: 'Le nombre de places ne peut pas être négatif !')]
    private ?int $availableSeats = null;

    #[ORM\ManyToOne(inversedBy: 'screenings')]
    #[ORM\JoinColumn(nullable: false, onDelete:'CASCADE')]
    #[Assert\NotNull(message: 'Choisis un film !')]
    private ?Film $film = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStartsAt(): ?\DateTimeImmutable
    {
        return $this->startsAt;
    }

    public function setStartsAt(?\DateTimeImmutable $startsAt): static
    {
        $this->startsAt = $startsAt;

        return $this;
    }

    public function getRoom(): ?string
    {
        return $this->room;
    }

    public function setRoom(string $room): static
    {
        $this->room = $room;

        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(?string $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getAvailableSeats(): ?int
    {
        return $this->availableSeats;
    }

    public function setAvailableSeats(?int $availableSeats): static
    {
        $this->availableSeats = $availableSeats;

        return $this;
    }

    public function getFilm(): ?Film
    {
        return $this->film;
    }

    public function setFilm(?Film $film): static
    {
        $this->film = $film;

        return $this;
    }
}
