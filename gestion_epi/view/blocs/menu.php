<?php
/**
 * Menu principal de l'appli Web (barre latérale)
 * L'entrée correspondant à la page courante est mise en évidence
 * @version 20261218
 */
$currentRoute = isset($_GET['route']) ? $_GET['route'] : '';

$icons = array(
    'home'          => '<path d="M4 11l8-7 8 7"/><path d="M6 10v10h12V10"/>',
    'manufacturers' => '<path d="M3 20V11l6 3v-3l6 3V6h3v14z"/>',
    'types'         => '<path d="M3 12V4h8l9 9-8 8z"/><circle cx="7.5" cy="8.5" r="1"/>',
    'models'        => '<path d="M4 16v-1a8 8 0 0 1 16 0v1"/><path d="M2.5 16h19"/><path d="M9 7.5l1.2 3.5h3.6L15 7.5"/>'
);

$items = array(
    ''              => array('.', 'Accueil', 'home'),
    'manufacturers' => array('.?route=manufacturers', 'Fabricants', 'manufacturers'),
    'types'         => array('.?route=types', 'Types', 'types'),
    'models'        => array('.?route=models', 'Modèles', 'models')
);

foreach ($items as $route => $item) {
    $active = ($route === $currentRoute);
    echo '<li><a href="' . $item[0] . '"' . ($active ? ' class="active" aria-current="page"' : '') . '>';
    echo '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[$item[2]] . '</svg>';
    echo '<span>' . $item[1] . '</span></a></li>' . "\n";
}
