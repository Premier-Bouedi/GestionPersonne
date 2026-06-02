<?php

/**
 * Zone de Test - Application de Gestion des Étudiants et Professeurs
 * 
 * Ce script teste les classes Personne, Etudiant et Professeur
 * en créant des instances et en affichant leurs informations.
 * 
 * @author Développement PHP
 * @version 1.0
 */

// Inclusion des fichiers de classes
require_once 'src/Personne.php';
require_once 'src/Etudiant.php';
require_once 'src/Professeur.php';

echo "====================================================\n";
echo "   APPLICATION DE GESTION DES ÉTUDIANTS ET PROFESSEURS\n";
echo "====================================================\n\n";

// ============================================================
// 1. CRÉATION ET AFFICHAGE DE L'ÉTUDIANT
// ============================================================
echo "--- INFORMATIONS DE L'ÉTUDIANT ---\n";
echo "Création: Etudiant(nom='Ahmed', prenom='Ali', age=20, note=15)\n";
echo "------------------------------------\n";

$etudiant = new Etudiant("Ahmed", "Ali", 20, 15);
$etudiant->afficher();

echo "\n";

// ============================================================
// 2. CRÉATION ET AFFICHAGE DU PROFESSEUR
// ============================================================
echo "--- INFORMATIONS DU PROFESSEUR ---\n";
echo "Création: Professeur(nom='Sara', prenom='Karim', age=40, specialite='Développement Web')\n";
echo "------------------------------------\n";

$professeur = new Professeur("Sara", "Karim", 40, "Développement Web");
$professeur->afficher();

echo "\n";

// ============================================================
// 3. AFFICHAGE DU RÉSUMÉ D'ADMISSION
// ============================================================
echo "====================================================\n";
echo "                    RÉSUMÉ D'ADMISSION\n";
echo "====================================================\n";
echo "Étudiant: " . $etudiant->getPrenom() . " " . $etudiant->getNom() . 
     " (Note: " . $etudiant->getNote() . ") -> " . $etudiant->estAdmis() . "\n";
echo "====================================================\n";
?>
