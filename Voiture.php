<?php

declare(strict_types=1);
require_once 'Vehicule.php';
class Voiture extends Vehicule
{
    private int $nombrePlaces;

    public function __construct(
        string $immatriculation,
        string $marque,
        string $modele,
        int $kilometrage,
        int $nombrePlaces
    ) {
        if ($nombrePlaces <= 0) {
            throw new Exception("Le nombre de places doit etre superieur a 0.");
        }

        parent::__construct($immatriculation, $marque, $modele, $kilometrage);
        $this->nombrePlaces = $nombrePlaces;
    }

    public function getNombrePlaces(): int
    {
        return $this->nombrePlaces;
    }

    public function prixJour(): float
    {
        $prix = 80000.0;

        if ($this->nombrePlaces > 5) {
            $prix += 10000.0;
        }

        return $prix;
    }

    // --- Q10 : Redefinition de decrire() dans Voiture ---
    public function decrire(): string
    {
        return parent::decrire() . ' - ' . $this->nombrePlaces . ' places';
    }
}
/* Si on ecrit new Vehicule(...), PHP leve une erreur fatale :
 "Error: Cannot instantiate abstract class Vehicule"
 car une classe abstraite ne peut pas etre instanciee */