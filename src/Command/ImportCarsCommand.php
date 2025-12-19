<?php

namespace App\Command;

use App\Entity\Car;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:import-cars', description: 'Importa coches desde un JSON sin borrar la BDD')]
class ImportCarsCommand extends Command
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        // lee el archivo JSON
        $jsonPath = 'src/Data/cars.json'; 
        $data = json_decode(file_get_contents($jsonPath), true);

        foreach ($data as $item) {
            $car = new Car();
            $car->setBrand($item['brand']);
            $car->setModel($item['model']);
            $car->setYear($item['year']);
            $car->setTransmission($item['transmission']);
            $car->setMileage($item['mileage']);
            $car->setPrice($item['price']);
            $car->setImage($item['image']);
            
            $this->entityManager->persist($car);
        }

        // guarda en la base de datos
        $this->entityManager->flush();

        $io->success('¡Coches importados con éxito sin borrar los datos anteriores!');

        return Command::SUCCESS;
    }
}
