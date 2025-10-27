<?php
include 'config.php';
$pageTitle = 'Audio';
include 'header.php';
?>

<div class="page-header">
    <h1>🎵 Audio Collection</h1>
    <p class="subtitle">Browse our extensive audio library</p>
</div>

<div class="content-section">
    <div class="items-grid">
        <?php foreach ($audioData as $audio): ?>
            <div class="item-card">
                <div class="item-header">
                    <h3><?php echo $audio['title']; ?></h3>
                    <span class="badge"><?php echo $audio['genre']; ?></span>
                </div>
                <div class="item-details">
                    <p><strong>Artist:</strong> <?php echo $audio['artist']; ?></p>
                    <p><strong>Duration:</strong> <?php echo $audio['duration']; ?></p>
                    <p><strong>Release Date:</strong> <?php echo date('F j, Y', strtotime($audio['release_date'])); ?></p>
                </div>
                <div class="item-footer">
                    <button class="btn-primary">Play</button>
                    <button class="btn-secondary">Add to Playlist</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="summary-box">
        <h3>Collection Summary</h3>
        <p>Total Tracks: <strong><?php echo count($audioData); ?></strong></p>
        <p>Genres: 
            <?php 
            $genres = array_unique(array_column($audioData, 'genre'));
            echo implode(', ', $genres);
            ?>
        </p>
    </div>
</div>

<?php include 'footer.php'; ?>
