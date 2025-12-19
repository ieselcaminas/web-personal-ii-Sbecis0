<?php

namespace App\Controller;

use App\Repository\CarRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CarController extends AbstractController
{
    #[Route('/car', name: 'app_car_listing')]
    public function index(CarRepository $carRepository): Response
        {
            // Buscamos todos los coches de la base de datos
            $cars = $carRepository->findAll();

            return $this->render('page/car.html.twig', [
                'cars' => $cars,
            ]);
        }
    }
