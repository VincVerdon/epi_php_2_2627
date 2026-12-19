<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Appli WebEPI</title>
    <link rel="stylesheet" type="text/css" href="css/global.css" />
</head>

<body>
<div class="app">

<aside class="sidebar">
	<a class="brand" href=".">
		<svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 16v-1a8 8 0 0 1 16 0v1"/><path d="M2.5 16h19"/><path d="M9 7.5l1.2 3.5h3.6L15 7.5"/></svg>
		<span>Gestion EPI</span>
	</a>
	<nav aria-label="Navigation principale">
    	<ul>
    		<?php 
    		  require_once 'menu.php';
    		?>
    		
    	</ul>
	</nav>
</aside>

<div class="content">

<header class="topbar">
	<button type="button" class="burger" aria-label="Ouvrir ou fermer le menu" onclick="document.querySelector('.app').classList.toggle('collapsed')">
		<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
	</button>
</header>

<?php 
if (!empty($_SESSION['notification'])) {
    $notificationType = (isset($_SESSION['notification_type']) && $_SESSION['notification_type'] === 'error') ? 'error' : 'success';
    echo '<div id="notification" class="' . $notificationType . '" role="status">' . htmlspecialchars($_SESSION['notification'], ENT_QUOTES, 'UTF-8') . '</div>';
    unset($_SESSION['notification'], $_SESSION['notification_type']);
}
?>
<article>
