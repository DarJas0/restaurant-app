<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Product;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $products = [
            ['Pizza Salami', 1250, 'Der Klassiker mit pikanter Salami', 'Hauptspeise'],
            ['Pizza Margherita', 990, 'Tomatensoße, Mozzarella, Basilikum', 'Hauptspeise'],
            ['Pizza Hawaii', 1150, 'Schinken und Ananas (Streitbar aber lecker)', 'Hauptspeise'],
            ['Pasta Carbonara', 1300, 'Mit Speck und Ei-Sahne-Soße', 'Hauptspeise'],
            ['Coca Cola 0,33l', 350, 'Eiskalt und erfrischend', 'Getränk'],
            ['Wasser Sprudel', 250, 'Stillt den Durst', 'Getränk'],
            ['Tiramisu', 650, 'Hausgemacht nach Oma-Rezept', 'Dessert'],
        ];

        foreach($products as $data){
            $product = new Product();
            $product->setName($data[0]);
            $product->setPrice($data[1]);
            $product->setDescription($data[2]);
            $product->setCategory($data[3]);
            

            $manager->persist($product);
        }

        $manager->flush();
    }
}
