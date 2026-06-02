<?php

/**
 * Application de Gestion des Étudiants et Professeurs
 * Utilise la programmation orientée objet en PHP
 */

// Inclure les fichiers de classes
require_once 'classes/Personne.php';
require_once 'classes/Etudiant.php';
require_once 'classes/Professeur.php';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Étudiants et Professeurs</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            background-color: #f5f5f5;
        }
        
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        h1 {
            color: #333;
            text-align: center;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
        
        h2 {
            color: #007bff;
            border-left: 4px solid #007bff;
            padding-left: 10px;
            margin-top: 20px;
        }
        
        .info {
            background-color: #f9f9f9;
            padding: 15px;
            border-left: 4px solid #28a745;
            margin: 15px 0;
        }
        
        .info strong {
            color: #333;
        }
    </style>
</head>
<body>
    <h1>📚 Gestion des Étudiants et Professeurs</h1>
    
    <div class="container">
        <h2>👨‍🎓 Informations de l'Étudiant</h2>
        
        <?php
        // Créer un objet Etudiant
        $etudiant = new Etudiant("Admed", "ali", 20, 15);
        ?>
        
        <div class="info">
            <?php $etudiant->afficher(); ?>
        </div>
    </div>
    
    <div class="container">
        <h2>👨‍🏫 Informations du Professeur</h2>
        
        <?php
        // Créer un objet Professeur
        $professeur = new Professeur("Sara", "Karim", 40, "Développement Web");
        ?>
        
        <div class="info">
            <?php $professeur->afficher(); ?>
        </div>
    </div>
</body>
</html>
