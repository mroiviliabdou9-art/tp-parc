<?php

declare(strict_types=1);
require_once 'Vehicule.php';
    
class Moto extends Vehicule
{
    private int $cylindree;

    public function __construct(
        string $immatriculation,
        string $marque,
        string $modele,
        int $kilometrage,
        int $cylindree
    ) {
        if ($cylindree <= 0) {
            throw new Exception("La cylindree doit etre superieure a 0 cm3.");
        }

        parent::__construct($immatriculation, $marque, $modele, $kilometrage);
        $this->cylindree = $cylindree;
    }

    public function getCylindree(): int
    {
        return $this->cylindree;
    }

    public function prixJour(): float
    {
        $prix = 25000.0;

        if ($this->cylindree > 250) {
            $prix += 15000.0;
        }

        return $prix;
    }

    public function decrire(): string
    {
        return parent::decrire() . ' - ' . $this->cylindree . ' cm3';
    }
}