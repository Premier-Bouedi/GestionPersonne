<?php

/**
 * Autoloader PSR-4 pour les classes du projet
 * 
 * Charge automatiquement les classes dans le répertoire src/
 * en suivant la convention PSR-4.
 * 
 * @param string $class Le nom complet de la classe
 * @return void
 */
spl_autoload_register(function ($class) {
    // Le chemin vers le répertoire contenant les classes
    $base_dir = __DIR__ . '/src/';

    // On remplace les backslash par des slash (au cas où)
    $file = $base_dir . str_replace('\\', '/', $class) . '.php';

    // Si le fichier existe, on l'inclut
    if (file_exists($file)) {
        require_once $file;
    }
});
?>
