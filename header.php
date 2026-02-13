<?php
session_start();
require_once 'Database/functii.php';

//Facem logging pentru fiecare vizita de pagina cu exceptia login register si logout
$page = basename($_SERVER['PHP_SELF']);
$ignore_pages = ['login.php', 'register.php', 'logout.php'];

if (!in_array($page, $ignore_pages)) {
    db_execute(
        "INSERT INTO visits (ip_address, page, visited_at) VALUES (?, ?, NOW())",
        [$_SERVER['REMOTE_ADDR'], $page]
    );
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Revista de Muzica CatBeats">
    <meta name="keywords" content="revista de muzica, muzica veche, stiri, catbeats">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catbeats - Revista de Muzica</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Catbeats</h1>
    <hr>
    <div class="header-container">
        <nav>
            <a href="index.php">Proiect</a>
            <a href="Articole.php">Articole</a>
            <a href="scenaIndie.php">Scena Indie</a>
            <?php if(isset($_SESSION['username'])): ?>
                <span>Bun venit, <?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="logout.php">Logout</a>
            	<a href="statistici.php">Statistici</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Inregistrare</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<hr>
