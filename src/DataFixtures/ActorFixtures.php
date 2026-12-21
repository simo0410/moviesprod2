<?php

namespace App\DataFixtures;

use App\Entity\Actor;
use DateTime;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ActorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
       $data = [
           [
                "firstname"=>"Harrison",   
                "lastname"=>"Ford",   
                "birthdate"=>"13/07/1942",   
                "gender"=>"h",   
                "picture"=>"harrison_ford.jpg",   
           ],
           [
                "firstname" => "Robert",
                "lastname" => "Pattinson",
                "birthdate" => "13/05/1986",
                "gender" => "h",
                "picture" => "robert_pattinson.jpg",
            ],
            [
                "firstname" => "Zendaya",
                "lastname" => "Coleman",
                "birthdate" => "01/09/1996",
                "gender" => "f",
                "picture" => "zendaya.jpg",
            ],
            [
                "firstname" => "Sean",
                "lastname" => "Young",
                "birthdate" => "20/11/1959",
                "gender" => "f",
                "picture" => "sean_young.jpg",
            ],
            [
                "firstname" => "Jung",
                "lastname" => "Ho-yeon",
                "birthdate" => "23/06/1994",
                "gender" => "f",
                "picture" => "Jung_Ho-yeon.jpg",
            ],
            [
                "firstname" => "Jo",
                "lastname" => "In-sung",
                "birthdate" => "28/07/1981",
                "gender" => "h",
                "picture" => "Jo_In-sung.jpg",
            ],
            [
                "firstname" => "Tom",
                "lastname" => "Hanks",
                "birthdate" => "09/07/1956",
                "gender" => "h",
                "picture" => "tom_hanks.jpg",
            ],
            [
                "firstname" => "Robin",
                "lastname" => "Wright",
                "birthdate" => "08/04/1966",
                "gender" => "f",
                "picture" => "robin_wright.jpg",
            ],
            [
                "firstname" => "Robert",
                "lastname" => "De Niro",
                "birthdate" => "17/08/1943",
                "gender" => "h",
                "picture" => "robert_deniro.jpg",
            ],
            [
                "firstname" => "Marlon",
                "lastname" => "Brando",
                "birthdate" => "03/04/1924",
                "gender" => "h",
                "picture" => "marlon_brando.jpg",
            ],
            [
                "firstname" => "Denzel",
                "lastname" => "Washington",
                "birthdate" => "28/12/1954",
                "gender" => "h",
                "picture" => "denzel_washington.jpg",
            ],
       ];

       foreach($data as $row) {
            $actor = new Actor();

            $actor->setFirstname($row["firstname"]);
            $actor->setLastname($row["lastname"]);

            $birthdate = DateTime::createFromFormat("d/m/Y", $row["birthdate"]);
            $actor->setBirthDate($birthdate);

            $actor->setGender($row["gender"]);
            $actor->setPicture($row["picture"]);

            $manager->persist($actor);

            //Enregistrer une référence à cet acteur
            $this->addReference($row["firstname"]."-".$row["lastname"], $actor);
       }

        $manager->flush();
    }
}
