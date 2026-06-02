<?php

/**
 * Classe Professeur - Hérite de Personne
 */
class Professeur extends Personne
{
    // Attribut spécifique à Professeur
    private $specialite;

    /**
     * Constructeur de la classe Professeur
     * 
     * @param string $nom
     * @param string $prenom
     * @param int $age
     * @param string $specialite
     */
    public function __construct($nom, $prenom, $age, $specialite)
    {
        parent::__construct($nom, $prenom, $age);
        $this->specialite = $specialite;
    }

    /**
     * Méthode pour afficher les informations du professeur
     */
    public function afficher()
    {
        parent::afficher();
        echo "Spécialité: " . $this->specialite . "<br>";
    }
}
?>
