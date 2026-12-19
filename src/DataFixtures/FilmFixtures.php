<?php

namespace App\DataFixtures;

use App\Entity\Actor;
use App\Entity\Category;
use App\Entity\Director;
use App\Entity\Film;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class FilmFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            [
                "titre" => "Blade Runner",
                "description" => "Un chasseur de replicant qui tombe amoureux d'un robot...",
                "actors" => [
                    [
                        "firstname" => "Harrison",
                        "lastname" => "Ford",
                    ],
                    [
                        "firstname" => "Sean",
                        "lastname" => "Young",
                    ],
                ],
                "annee" => 1982,
                "category" => "science-fiction",
                "director" => [
                    "firstname" => "James",
                    "lastname" => "Cameron",
                ],
                "poster" => "blade_runner.jpg",
            ],
            [
                "titre" => "The drama",
                "description" => "Un couple qui se déchire...",
                "actors" => [
                    [
                        "firstname" => "Robert",
                        "lastname" => "Pattinson",
                    ],
                    [
                        "firstname" => "Zendaya",
                        "lastname" => "Coleman",
                    ],
                ],
                "annee" => 2005,
                "category" => "drame",
                "director" => [
                    "firstname" => "James",
                    "lastname" => "Cameron",
                ],

                "poster" => "the_drama.jpg",
            ],
            [
                "titre" => "Hope",
                "description" => "Un petit village attaqué par des extra-terrestres...",
                "actors" => [
                    [
                        "firstname" => "Jung",
                        "lastname" => "Ho-yeon",
                    ],
                    [
                        "firstname" => "Jo",
                        "lastname" => "In-sung",
                    ],
                ],
                "annee" => 1998,
                "category" => "action",
                "director" =>[
                    "firstname"=> "Christopher",
                    "lastname"=> "Nolan",
                ],
                 
                "poster" => "hope.jpg",
            ],
            [
                "titre" => "Forrest Gump",
                "description" => "Un homme simple d'esprit qui traverse sans le vouloir les grands événements de l'histoire ",
                "actors" => [
                    [
                        "firstname" => "Tom",
                        "lastname" => "Hanks",
                    ],
                    [
                        "firstname" => "Robin",
                        "lastname" => "Wright",
                    ],
                ],
                "annee" => 1994,
                "category" => "drame",
                "director" => [
                        "firstname" => "Oliver",
                        "lastname" => "Stone",
                ],
                
                "poster" => "forrest_gump.jpg",
            ],
            [
                "titre" => "Malcolm x",
                "description" => null,
                "actors" => [
                    [
                        "firstname" => "Denzel",
                        "lastname" => "Washington",
                    ],
                ],
                "annee" => 1999,
                "category" => "drame",
                "director" => [
                    "firstname" => "Spike",
                    "lastname" => "Lee",
                ],

                "poster" => "malcolm_x.jpg",
            ],
            [
                "titre" => "Les Affranchis",
                "description" => "Un film gangster la mafia et ses trahison ",
                "actors" => [
                    [
                        "firstname" => "Robert",
                        "lastname" => "De Niro",
                    ],
                ],
                "annee" => 1990,
                "category" => "drame",
                "director" => null,
                "poster" => null,
            ],
            [
                "titre" => "Le Parrain",
                "description" => "Un film culte de marlon brando ",
                "actors" => [
                    [
                        "firstname" => "Marlon",
                        "lastname" => "Brando",
                    ],
                    [
                        "firstname" => "Robert",
                        "lastname" => "De Niro",
                    ],
                ],
                "annee" => 1972,
                "category" => "drame",
                "director" => [
                    "firstname" => "Francis",
                    "lastname" => "Ford",
                ],
                "poster" => "le_Parrain.jpg",
            ],

        ];

        foreach ($data as $row) {
            $film = new Film();
            $film->setTitre($row["titre"]);
            $film->setDescription($row["description"]);
            $film->setAnnee($row["annee"]);




            foreach ($row["actors"] as $actorData) {
                //Récupérer l'acteur qui a ce prénom et ce nom
                $actor = $this->getReference($actorData["firstname"] . "-" . $actorData["lastname"], Actor::class);

                $film->addActor($actor);
            }
            //Récuperer le réalisateur
            // sans boucle on lit directement la case director un seul pas comme actors plusieurs
            if ($row["director"] !== null) {  //si le réalisateur existe
                $directorData = $row["director"];   // on lit la case du tableau
                $director = $this->getReference($directorData["firstname"] . "-" . $directorData["lastname"], Director::class); // on récupére l'objet
                $film->setDirector($director);    // on le donne au film
            }



            //Récupérer la catégorie
            $category = $this->getReference($row["category"], Category::class);
            $film->setCategory($category);

            $film->setPoster($row["poster"]);

            $manager->persist($film);

            $this->addReference($row["titre"], $film);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            ActorFixtures::class,
            CategoryFixtures::class,
            DirectorFixtures::class,
        ];
    }
}
