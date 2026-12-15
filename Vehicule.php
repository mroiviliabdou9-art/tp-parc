<?php
declare(strict_types=1);
 class Vehicule {
    private string $immatriculation;
    private string $marque;
    private string $modele;
    protected int $kilometrage;

public function __construct(
    string $immatriculation,
    string $marque,
    string $modele,
    int $kilometrage    
){

    if ($kilometrage <0){
        throw new Exception(" Le kilometrage ne peut pas etre negatif");
    }

    $this->immatriculation = $immatriculation;
    $this->marque = $marque;
    $this->modele = $modele;
    $this->kilometrage = $kilometrage;
}

public function getImmatriculation(): string{
    return $this->immatriculation;;
}
public function getMarque(): string{
    return $this->marque;
}
public function getModele(): string{
    return $this->modele;
}
public function getKilometrage(): int{
    return $this->kilometrage;
}
/* On n'ecrit pas de setImmatriculation() car L'immatriculation c'est ce qui permet d'identifier un vehicule precis,
 La laisser modifiable par n'importe qui risquerait de fausser l'identification d'un vehicule */

public function ajouterKilometres(int $Km): void {
    if ($Km <=0) {
        throw new Exception("Le nombre de kilometre a ajouter doit etre positif.");
    }
    $this->kilometrage += $Km;
}

public function decrire(): string {
    $KmFormate = number_format($this->kilometrage, 0, ',','');
    return $this->immatriculation .''. $this->marque .''. $this->modele.''. $KmFormate .'Km';
}

public function prixLocation(int $jours): float {
    if ($jours <=0) {
        throw new Exception("La duree de location doit etre superieure a 0 jour.");
    }

    $total = $this->prixJour() * $jours;
    if($jours >=7) {
        $total *=0.90;
    }
    return round($total, 2);
}

 }