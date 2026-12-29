<?php

namespace App\DataFixtures;

use App\Entity\Film;
use App\Entity\Review;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ReviewFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
       /*  $data = [
            [
                "author" => "Sarah",
                "content" => "Un chef-d'oeuvre, la fin est incroyable.",
                "rating" => 5,
                "createdAt" => "2026-11-20 18:30",
                "film" => "Blade Runner",
            ],
            [
                "author" => "Lydia",
                "content" => "Beau film, mais un peu trop long !",
                "rating" => 3,
                "createdAt" => "2026-11-22 21:30",
                "film" => "The drama",
            ],
            [
                "author" => "Smith",
                "content" => "j'ai pas trop aimé !",
                "rating" => 3,
                "createdAt" => "2026-11-20 19:30",
                "film" => "The drama",
            ],
            [
                "author" => "Simo",
                "content" => "Beau film !",
                "rating" => 5,
                "createdAt" => "2026-11-23 16:38",
                "film" => "Forrest Gump",
            ],
            [
                "author" => "Selma",
                "content" => "Pas top !",
                "rating" => 3,
                "createdAt" => "2026-11-20 19:30",
                "film" => "Blade Runner",
            ],
        ];

        foreach ($data as $row) {
            $review = new Review();

            $review->setAuthor($row["author"]);
            $review->setContent($row["content"]);
            $review->setCreatedAt(new \DateTimeImmutable($row["createdAt"]));
            $review->setRating($row["rating"]);
            $film = $this->getReference($row["film"], Film::class);
            $review->setFilm($film);

            $manager->persist($review);
        }

        $manager->flush(); */
    }
    public function getDependencies(): array
    {
        return [
            FilmFixtures::class
        ];
    }
}
