<?php

class Chien {

    // variables d'instance
    private $race;
    private $nom;

    // constructeur
    public function __construct($race, $nom) {
        $this->race = $race;
        $this->nom = $nom;
}

    // méthode
    public function aboyer() {
        echo "Woof ! Je suis {$this->nom}\n";

    }

    // création de l'objet $chien1
    $chien1 = new Chien("berger allemand", "Rex");

    // Afichage du nom et de la race du chien
    echo "Nom : {$chien1->nom}\n";
    echo "race : {$chien1->race}\n";

    // Changer le nom du chien
    $chien1->nom = "Max";

    // Appel de la méthode aboyer
    $chien1->aboyer();
}
?>
