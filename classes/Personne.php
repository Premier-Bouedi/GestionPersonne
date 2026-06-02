<?php

/**
 * Classe Personne - Classe parent pour Etudiant et Professeur
 */
class Personne
{
    // Attributs
    protected $nom;
    protected $prenom;
    protected $age;

    /**
     * Constructeur de la classe Personne
     * 
     * @param string $nom
     * @param string $prenom
     * @param int $age
     */
    public function __construct($nom, $prenom, $age)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->age = $age;
    }

    /**
     * Méthode pour afficher les informations de la personne
     */
    public function afficher()
    {
        echo "Nom: " . $this->nom . "<br>";
        echo "Prénom: " . $this->prenom . "<br>";
        echo "Âge: " . $this->age . "<br>";
    }
}
?>
