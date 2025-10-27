<?php
include 'config.php';
$pageTitle = 'Home';
include 'header.php';
?>

<div class="page-header">
    <h1>Welcome to <?php echo $siteInfo['name']; ?></h1>
    <p class="subtitle"><?php echo $siteInfo['description']; ?></p>
</div>

<div class="dashboard">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🎵</div>
            <h3>Audio Tracks</h3>
            <p class="stat-number"><?php echo count($audioData); ?></p>
            <a href="audio.php" class="btn-link">View All</a>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">🎬</div>
            <h3>Video Content</h3>
            <p class="stat-number"><?php echo count($videoData); ?></p>
            <a href="video.php" class="btn-link">View All</a>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">🎨</div>
            <h3>Graphics</h3>
            <p class="stat-number"><?php echo count($graphicsData); ?></p>
            <a href="graphics.php" class="btn-link">View All</a>
        </div>
    </div>
    
    <div class="recent-section">
        <h2>Recent Audio Tracks</h2>
        <div class="items-preview">
            <?php foreach (array_slice($audioData, 0, 2) as $audio): ?>
                <div class="preview-card">
                    <h4><?php echo $audio['title']; ?></h4>
                    <p><strong>Artist:</strong> <?php echo $audio['artist']; ?></p>
                    <p><strong>Genre:</strong> <?php echo $audio['genre']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="recent-section">
        <h2>Recent Videos</h2>
        <div class="items-preview">
            <?php foreach (array_slice($videoData, 0, 2) as $video): ?>
                <div class="preview-card">
                    <h4><?php echo $video['title']; ?></h4>
                    <p><strong>Director:</strong> <?php echo $video['director']; ?></p>
                    <p><strong>Category:</strong> <?php echo $video['category']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
