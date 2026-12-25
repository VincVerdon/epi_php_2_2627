
<?php

$current_route = $_GET['route'] ?? '';

$menu_items = [
    'materials'     => 'Matériels',
    'manufacturers' => 'Fabricants',
    'models'        => 'Modèles',
    'types'         => 'Types',
    'users'         => 'Utilisateurs',
    'controls'      => 'Contrôles périodiques'
];

?>

<aside class="sidebar">

    <div class="sidebar-brand">
        <img src="pictures/epi.png"
             alt="Logo Gestion EPI">

        <div>
            <h2>Gestion EPI</h2>
            <span>Gestion des équipements</span>
        </div>
    </div>

    <nav class="sidebar-nav">

        <p class="menu-title">GESTION</p>

        <?php foreach ($menu_items as $route => $label): ?>

            <a href="?route=<?= $route ?>"
               class="nav-link <?= $current_route === $route ? 'active' : '' ?>">

                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>

            </a>

        <?php endforeach; ?>

    </nav>

    <div class="sidebar-footer">
        SAE 502 — BUT R&T
    </div>

</aside>
