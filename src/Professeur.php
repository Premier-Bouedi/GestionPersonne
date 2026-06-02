<?php

/**
 * Classe Professeur - Hérite de Personne
 * 
 * Gère les informations spécifiques à un professeur incluant sa spécialité.
 * Étend la classe Personne avec un attribut privé de spécialité et une
 * redéfinition de la méthode afficher().
 * 
 * @author Développement PHP
 * @version 1.0
 */
class Professeur extends Personne
{
    /**
     * @var string Spécialité du professeur
     */
    private $specialite;

    /**
     * Constructeur de la classe Professeur
     * 
     * Initialise un professeur en appelant le constructeur parent
     * via parent::__construct() et en initialisant la spécialité.
     * 
     * @param string $nom Le nom du professeur
     * @param string $prenom Le prénom du professeur
     * @param int $age L'âge du professeur
     * @param string $specialite La spécialité du professeur
     */
    public function __construct($nom, $prenom, $age, $specialite)
    {
        parent::__construct($nom, $prenom, $age);
        $this->specialite = $specialite;
    }

    /**
     * Redéfinition de la méthode afficher()
     * 
     * Affiche les informations du professeur (hérités et spécifiques)
     * incluant la spécialité.
     * 
     * @return void
     */
    public function afficher()
    {
        parent::afficher();
        echo "Spécialité: " . $this->specialite . "\n";
    }

    /**
     * Récupère la spécialité du professeur
     * 
     * @return string
     */
    public function getSpecialite()
    {
        return $this->specialite;
    }

    /**
     * Définit la spécialité du professeur
     * 
     * @param string $specialite La nouvelle spécialité
     * @return void
     */
    public function setSpecialite($specialite)
    {
        $this->specialite = $specialite;
    }
}
?>
