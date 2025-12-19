<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Car;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $car = new Car();
        $car->setBrand('Mercedes');
        $car->setModel('Benz R3');
        $car->setYear(2015);
        $car->setTransmission('Auto');
        $car->setMileage(25);
        $car->setPrice(99.00);
        $car->setImage('car-rent-1.png'); 
        $manager->persist($car);

        $manager->flush();
    }
}
# este archivo ya no es necesario para importar coches desde JSON, pero lo dejo por si acaso hay que trabajar en equipo o s
# si por error borras una tabla o cambias algo y quieres volver a tener datos de prueba 