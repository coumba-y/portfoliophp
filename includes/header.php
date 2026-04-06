<!DOCTYPE html>
<html lang="fr">
6 BTS SIO1 - Référencement & Programmation Web - TP Portfolio PHP
<head>
<meta charset="UTF-8">
<title><?php echo $nom; ?> - Portfolio</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
<h1><?php echo $nom; ?></h1>
<nav>
<a href="index.php">Accueil</a>
<a href="vues/cv.php">CV</a>
<a href="vues/formation.php">Formations</a>
<a href="vues/projets.php">Projets</a>
<a href="vues/contact.php">Contact</a>
</nav>
</header>
<main>