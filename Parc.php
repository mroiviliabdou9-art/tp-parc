<?php

declare(strict_types=1);
require_once 'Vehicule.php';

class Parc
{
    // --- Q11 : Propriete privee $vehicules et methode ajouter() ---
    /** @var Vehicule[] */
    private array $vehicules = [];

    public function ajouter(Vehicule $v): void
    {
        $this->vehicules[] = $v;
    }

    // --- Q12 : afficher(): void (tableau HTML description + prix par jour) ---
    public function afficher(): void
    {
        echo '<table border="1" cellpadding="6" cellspacing="0">';
        echo '<tr><th>Description</th><th>Prix par jour</th></tr>';

        foreach ($this->vehicules as $vehicule) {
            $desc = htmlspecialchars($vehicule->decrire(), ENT_QUOTES, 'UTF-8');
            $prix = number_format($vehicule->prixJour(), 0, ',', ' ') . ' Ar';
            echo "<tr><td>{$desc}</td><td>{$prix}</td></tr>";
        }

        echo '</table>';
    }

    // --- Q13 : plusCher(): Vehicule (sans instanceof ni get_class) ---
    public function plusCher(): Vehicule
    {
        if (empty($this->vehicules)) {
            throw new Exception("Le parc est vide.");
        }

        $max = $this->vehicules[0];

        foreach ($this->vehicules as $vehicule) {
            if ($vehicule->prixJour() > $max->prixJour()) {
                $max = $vehicule;
            }
        }

        return $max;
    }
}