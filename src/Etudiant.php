<?php

/**
 * Classe Etudiant - Hérite de Personne
 * 
 * Gère les informations spécifiques à un étudiant incluant sa note
 * et son statut d'admission. Étend la classe Personne avec un attribut
 * de note privé et des méthodes propres aux étudiants.
 * 
 * @author Développement PHP
 * @version 1.0
 */
class Etudiant extends Personne
{
    /**
     * @var float Note de l'étudiant
     */
    private $note;

    /**
     * Constructeur de la classe Etudiant
     * 
     * Initialise un étudiant en appelant le constructeur parent
     * via parent::__construct() et en initialisant la note.
     * 
     * @param string $nom Le nom de l'étudiant
     * @param string $prenom Le prénom de l'étudiant
     * @param int $age L'âge de l'étudiant
     * @param float $note La note de l'étudiant
     */
    public function __construct($nom, $prenom, $age, $note)
    {
        parent::__construct($nom, $prenom, $age);
        $this->note = $note;
    }

    /**
     * Redéfinition de la méthode afficher()
     * 
     * Affiche les informations de l'étudiant (hérités et spécifiques)
     * incluant la note et le statut d'admission.
     * 
     * @return void
     */
    public function afficher()
    {
        parent::afficher();
        echo "Note: " . $this->note . "\n";
        echo "Statut: " . $this->estAdmis() . "\n";
    }

    /**
     * Vérifie si l'étudiant est admis
     * 
     * Un étudiant est admis si sa note est supérieure ou égale à 10.
     * 
     * @return string Retourne "ADMIS" si note >= 10, sinon "NON ADMIS"
     */
    public function estAdmis()
    {
        if ($this->note >= 10) {
            return "ADMIS";
        } else {
            return "NON ADMIS";
        }
    }

    /**
     * Récupère la note de l'étudiant
     * 
     * @return float
     */
    public function getNote()
    {
        return $this->note;
    }

    /**
     * Définit la note de l'étudiant
     * 
     * @param float $note La nouvelle note
     * @return void
     */
    public function setNote($note)
    {
        $this->note = $note;
    }
}
?>
