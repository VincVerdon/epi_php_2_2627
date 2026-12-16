<?php
/**
 * Amorçage des tests unitaires
 * Charge les classes du projet avec la même règle que www/index.php :
 * le namespace correspond au dossier (ex : model\Type => model/Type.php)
 * @version 20261216
 */
spl_autoload_register(function ($class) {
    $path = __DIR__ . '/../' . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    if (is_file($path)) {
        require_once $path;
    }
});
