<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Patient;

class PatientFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $patient = new Patient();
            $patient->setNom("Nom$i");
            $patient->setPrenom("Prenom$i");
            $patient->setAdresse("Adresse $i");
            $patient->setTelephone("77000000$i");
            $patient->setLogin("patient$i");
            $patient->setPassword(1234); // ✅ OBLIGATOIRE

            $manager->persist($patient);
        }

        $manager->flush();
    }
}
