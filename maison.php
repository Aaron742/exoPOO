<?php
class Maison {
    private string $nom;
    private string $longueur;
    private string $largeur;
    private string $nbrEtages;

    public function __construct(string $nom, int $longueur, int $largeur, int $etages) {
        $this->nom = $nom;
        $this->longueur = $longueur;
        $this->largeur = $largeur;
        $this->nbrEtages = $etages;
    }

    public function surface() {
        return ($this->longueur * $this->largeur) * $this->nbrEtages;
    }
    public function getNom() {
        return $this->nom;
    }
    public function getNbrEtage() {
        return $this->nbrEtages;
    }
}
?>