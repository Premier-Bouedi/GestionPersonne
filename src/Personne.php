<?php

/**
 * Classe Personne - Classe parente pour Etudiant et Professeur
 * 
 * Gère les informations communes à tous les individus (nom, prénom, âge)
 * Cette classe utilise l'encapsulation avec des attributs protégés
 * pour permettre l'accès aux classes enfants.
 * 
 * @author Développement PHP
 * @version 1.0
 */
class Personne
{
    /**
     * @var string Nom de la personne
     */
    protected $nom;

    /**
     * @var string Prénom de la personne
     */
    protected $prenom;

    /**
     * @var int Âge de la personne
     */
    protected $age;

    /**
     * Constructeur de la classe Personne
     * 
     * Initialise les attributs de base pour toute personne.
     * 
     * @param string $nom Le nom de la personne
     * @param string $prenom Le prénom de la personne
     * @param int $age L'âge de la personne
     */
    public function __construct($nom, $prenom, $age)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->age = $age;
    }

    /**
     * Affiche les informations de base de la personne
     * 
     * Affiche le nom, prénom et âge avec des retours à la ligne
     * pour un affichage en console ou script.
     * 
     * @return void
     */
    public function afficher()
    {
        echo "Nom: " . $this->nom . "\n";
        echo "Prénom: " . $this->prenom . "\n";
        echo "Âge: " . $this->age . "\n";
    }

    /**
     * Récupère le nom de la personne
     * 
     * @return string
     */
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Récupère le prénom de la personne
     * 
     * @return string
     */
    public function getPrenom()
    {
        return $this->prenom;
    }

    /**
     * Récupère l'âge de la personne
     * 
     * @return int
     */
    public function getAge()
    {
        return $this->age;
    }
}
?>
