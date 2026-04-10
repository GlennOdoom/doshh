<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
if ($page === 'finance') $page = 'solutions';
$allowed_pages = ['home', 'about', 'services', 'projects', 'solutions', 'contact'];
if (!in_array($page, $allowed_pages)) $page = 'home';
include 'includes/header.php';
include "pages/{$page}.php";
include 'includes/footer.php';
?>
