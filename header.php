<?php
if (!isset($siteInfo)) {
    include 'config.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo $siteInfo['name']; ?></title>
    <link rel="stylesheet" href="style.php">
</head>
<body>
    <div class="container">
        <!-- Left Navigation Menu -->
        <nav class="sidebar">
            <div class="logo">
                <h2><?php echo $siteInfo['name']; ?></h2>
                <p class="tagline"><?php echo $siteInfo['tagline']; ?></p>
            </div>
            <ul class="nav-menu">
                <li><a href="home.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'home.php') ? 'active' : ''; ?>">
                    <span class="icon">🏠</span> Home
                </a></li>
                <li><a href="audio.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'audio.php') ? 'active' : ''; ?>">
                    <span class="icon">🎵</span> Audio
                </a></li>
                <li><a href="video.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'video.php') ? 'active' : ''; ?>">
                    <span class="icon">🎬</span> Video
                </a></li>
                <li><a href="graphics.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'graphics.php') ? 'active' : ''; ?>">
                    <span class="icon">🎨</span> Graphics
                </a></li>
                <li><a href="about.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'active' : ''; ?>">
                    <span class="icon">ℹ️</span> About
                </a></li>
            </ul>
        </nav>
        
        <!-- Main Content Area -->
        <main class="main-content">
