<?php
require_once 'config.php';
$pageTitle = 'Audio';
require_once 'header.php';
?>

<div class="page-header">
    <h1>🎵 Audio Collection</h1>
    <p class="subtitle">Browse our extensive audio library</p>
</div>

<div class="stats-bar">
    <div class="stat">
        <strong><?php echo count($audioData); ?></strong>
        <span>Total Tracks</span>
    </div>
    <div class="stat">
        <strong><?php 
            $genres = array_unique(array_column($audioData, 'genre'));
            echo count($genres); 
        ?></strong>
        <span>Genres</span>
    </div>
</div>

<div class="data-grid">
    <?php foreach ($audioData as $audio): ?>
    <div class="data-card">
        <div class="data-card-header">
            <span class="badge">Audio</span>
            <span class="id">#<?php echo $audio['id']; ?></span>
        </div>
        <h3><?php echo htmlspecialchars($audio['title']); ?></h3>
        <div class="data-details">
            <p><strong>Artist:</strong> <?php echo htmlspecialchars($audio['artist']); ?></p>
            <p><strong>Duration:</strong> <?php echo $audio['duration']; ?></p>
            <p><strong>Genre:</strong> <span class="tag"><?php echo $audio['genre']; ?></span></p>
            <p><strong>Release Date:</strong> <?php echo date('F j, Y', strtotime($audio['release_date'])); ?></p>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once 'footer.php'; ?>
