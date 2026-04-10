<?php
$current_page = isset($_GET['page']) ? $_GET['page'] : 'home';
if ($current_page === 'finance') $current_page = 'solutions';
$nav_items = [
    'home'     => 'Home',
    'about'    => 'About Us',
    'services' => 'Services',
    'projects' => 'Projects &amp; Solutions',
    'contact'  => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cimpex Ltd — Project Advisory &amp; International Consultancy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Barlow:wght@300;400;500;600&family=Barlow+Condensed:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>

<div class="cursor-dot" id="cursorDot"></div>
<div class="cursor-ring" id="cursorRing"></div>

<header class="site-header" id="site-header">
    <div class="header-inner">
        <a href="index.php" class="logo-wrap">
            <img src="assets/pictures/cimpex-logo.png" alt="Cimpex Ltd" class="logo-img">
        </a>

        <nav class="main-nav" id="main-nav">
<?php foreach ($nav_items as $key => $label): ?>
            <a href="index.php?page=<?= $key ?>" class="nav-link <?= $current_page === $key ? 'active' : '' ?>">
                <span class="nav-link-text"><?= $label ?></span>
                <span class="nav-link-bar"></span>
            </a>
<?php endforeach; ?>
            <a href="index.php?page=contact" class="nav-cta">
                Enquire Now
                <svg width="13" height="13" viewBox="0 0 14 14" fill="none"><path d="M2 7h10M7 2l5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </nav>

        <button class="menu-toggle" id="menu-toggle" aria-label="Toggle menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
    </div>
</header>

<main class="site-main">
