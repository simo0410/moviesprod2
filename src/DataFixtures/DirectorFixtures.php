<?php

namespace App\DataFixtures;

use App\Entity\Director;
use DateTime;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class DirectorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            [
                "firstname" => "James",
                "lastname" => "Cameron",
                "birthdate" => "16/08/1954",
                "nationality" => "Canadien",
            ],
            [
                "firstname" => "Oliver",
                "lastname" => "Stone",
                "birthdate" => "15/09/1946",
                "nationality" => "Américain",
            ],
            [
                "firstname" => "Christopher",
                "lastname" => "Nolan",
                "birthdate" => "30/07/1970",
                "nationality" => "Britannique",
            ],
            [
                "firstname" => "Francis",
                "lastname" => "Ford",
                "birthdate" => "27/02/1949",
                "nationality" => "Américain",
            ],
             [
                "firstname" => "Spike",
                "lastname" => "Lee",
                "birthdate" => "20/03/1957",
                "nationality" => "Américain",
            ],
            [
                "firstname" => "Bob",
                "lastname" => "Sull",
                "birthdate" => "27/02/1969",
                "nationality" => "Belge",
            ],
        ];

        foreach ($data as $row) {
            $director = new Director();

            $director->setFirstname($row["firstname"]);
            $director->setLastname($row["lastname"]);

            $birthdate = DateTime::createFromFormat("d/m/Y", $row["birthdate"]);
            $director->setBirthDate($birthdate);

            $director->setNationality($row["nationality"]);

            $manager->persist($director);

            //Enregistrer une référence à ce réalisateur
            $this->addReference($row["firstname"] . "-" . $row["lastname"], $director);
        }

        $manager->flush();
    }
}
