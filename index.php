<?php
declare(strict_types=1);
require_once 'Voiture.php';
require_once 'Moto.php';
require_once 'Parc.php';

 
try {
    $yaris = new Voiture('1234 TBA', 'Toyota', 'Yaris', 30000, 5);
    $h1    = new Voiture('5678 TBB', 'Hyundai', 'H1', 85000, 9);
    $ybr   = new Moto('9012 TBC', 'Yamaha', 'YBR', 12000, 125);
    $cb    = new Moto('3456 TBD', 'Honda', 'CB', 8000, 600);

    $parc = new Parc();
    $parc->ajouter($yaris);
    $parc->ajouter($h1);
    $parc->ajouter($ybr);
    $parc->ajouter($cb);

    $parc->afficher();

    echo '<p>Prix de location de la Yaris pour 3 jours : '
        . number_format($yaris->prixLocation(3), 0, ',', ' ') . ' Ar</p>';

    echo '<p>Prix de location de la Honda pour 8 jours : '
        . number_format($cb->prixLocation(8), 0, ',', ' ') . ' Ar</p>';

    echo '<p>Prix de location du H1 pour 7 jours : '
        . number_format($h1->prixLocation(7), 0, ',', ' ') . ' Ar</p>';

    $plusCher = $parc->plusCher();
    echo '<p>Vehicule le plus cher par jour : '
        . htmlspecialchars($plusCher->getMarque() . ' ' . $plusCher->getModele(), ENT_QUOTES, 'UTF-8')
        . ' (' . number_format($plusCher->prixJour(), 0, ',', ' ') . ' Ar)</p>';

    $yaris->ajouterKilometres(450);
    echo '<p>Kilometrage de la Yaris apres un trajet de 450 km : '
        . number_format($yaris->getKilometrage(), 0, ',', ' ') . ' km</p>';

    try {
        $ybr->ajouterKilometres(-100);
    } catch (Exception $e) {
        echo '<p>Ajout de -100 km a la Yamaha : '
            . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    }
} catch (Exception $e) {
    echo '<p>Erreur : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
}