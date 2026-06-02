<?php

/**
 * Classe Etudiant - Hérite de Personne
 */
class Etudiant extends Personne
{
    // Attribut spécifique à Etudiant
    private $note;

    /**
     * Constructeur de la classe Etudiant
     * 
     * @param string $nom
     * @param string $prenom
     * @param int $age
     * @param float $note
     */
    public function __construct($nom, $prenom, $age, $note)
    {
        parent::__construct($nom, $prenom, $age);
        $this->note = $note;
    }

    /**
     * Méthode pour afficher les informations de l'étudiant
     */
    public function afficher()
    {
        parent::afficher();
        echo "Note: " . $this->note . "<br>";
        echo "Statut: " . $this->estAdmis() . "<br>";
    }

    /**
     * Méthode qui vérifie si l'étudiant est admis
     * 
     * @return string
     */
    public function estAdmis()
    {
        if ($this->note >= 10) {
            return "ADMIS";
        } else {
            return "NON ADMIS";
        }
    }
}
?>
