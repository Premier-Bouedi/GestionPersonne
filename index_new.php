<?php

/**
 * Index Web - Interface visuelle pour l'application
 * 
 * Page HTML affichant les informations des étudiants et professeurs
 * de manière formatée et professionnelle.
 */

require_once 'autoload.php';
require_once 'src/Personne.php';
require_once 'src/Etudiant.php';
require_once 'src/Professeur.php';

// Créer les instances
$etudiant = new Etudiant("Ahmed", "Ali", 20, 15);
$professeur = new Professeur("Sara", "Karim", 40, "Développement Web");

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Étudiants et Professeurs</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 900px;
            width: 100%;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 300;
            letter-spacing: 2px;
        }
        
        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }
        
        .content {
            padding: 40px;
        }
        
        .section {
            margin-bottom: 40px;
        }
        
        .section:last-child {
            margin-bottom: 0;
        }
        
        .section-title {
            font-size: 1.8em;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
            display: inline-block;
        }
        
        .info-card {
            background: #f8f9fa;
            border-left: 5px solid #667eea;
            padding: 25px;
            border-radius: 8px;
            margin-top: 15px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #667eea;
            flex: 0 0 25%;
        }
        
        .info-value {
            color: #333;
            flex: 1;
            text-align: right;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.95em;
            margin-top: 5px;
        }
        
        .status-admis {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-non-admis {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .footer {
            background: #f8f9fa;
            padding: 20px 40px;
            text-align: center;
            color: #666;
            font-size: 0.9em;
            border-top: 1px solid #e0e0e0;
        }
        
        @media (max-width: 600px) {
            .header h1 {
                font-size: 1.8em;
            }
            
            .content {
                padding: 20px;
            }
            
            .info-row {
                flex-direction: column;
            }
            
            .info-value {
                text-align: left;
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎓 GESTION ACADÉMIQUE</h1>
            <p>Système de Gestion des Étudiants et Professeurs</p>
        </div>
        
        <div class="content">
            <!-- Section Étudiant -->
            <div class="section">
                <h2 class="section-title">👨‍🎓 Informations de l'Étudiant</h2>
                <div class="info-card">
                    <div class="info-row">
                        <span class="info-label">Nom</span>
                        <span class="info-value"><?php echo htmlspecialchars($etudiant->getNom()); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Prénom</span>
                        <span class="info-value"><?php echo htmlspecialchars($etudiant->getPrenom()); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Âge</span>
                        <span class="info-value"><?php echo $etudiant->getAge(); ?> ans</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Note</span>
                        <span class="info-value"><?php echo $etudiant->getNote(); ?>/20</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Résultat</span>
                        <span class="info-value">
                            <?php 
                            $status = $etudiant->estAdmis();
                            $statusClass = $status === "ADMIS" ? "status-admis" : "status-non-admis";
                            echo "<span class='status-badge $statusClass'>$status</span>";
                            ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Section Professeur -->
            <div class="section">
                <h2 class="section-title">👨‍🏫 Informations du Professeur</h2>
                <div class="info-card">
                    <div class="info-row">
                        <span class="info-label">Nom</span>
                        <span class="info-value"><?php echo htmlspecialchars($professeur->getNom()); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Prénom</span>
                        <span class="info-value"><?php echo htmlspecialchars($professeur->getPrenom()); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Âge</span>
                        <span class="info-value"><?php echo $professeur->getAge(); ?> ans</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Spécialité</span>
                        <span class="info-value"><?php echo htmlspecialchars($professeur->getSpecialite()); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>✨ Application orientée objet en PHP | Respecte les principes OOP et l'héritage</p>
        </div>
    </div>
</body>
</html>
