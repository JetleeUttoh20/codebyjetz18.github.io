<?php
include 'config.php';
$pageTitle = 'Video';
include 'header.php';
?>

<div class="page-header">
    <h1>🎬 Video Collection</h1>
    <p class="subtitle">Discover amazing video content</p>
</div>

<div class="content-section">
    <div class="items-grid">
        <?php foreach ($videoData as $video): ?>
            <div class="item-card">
                <div class="item-header">
                    <h3><?php echo $video['title']; ?></h3>
                    <span class="badge"><?php echo $video['category']; ?></span>
                </div>
                <div class="item-details">
                    <p><strong>Director:</strong> <?php echo $video['director']; ?></p>
                    <p><strong>Duration:</strong> <?php echo $video['duration']; ?></p>
                    <p><strong>Release Date:</strong> <?php echo date('F j, Y', strtotime($video['release_date'])); ?></p>
                </div>
                <div class="item-footer">
                    <button class="btn-primary">Watch Now</button>
                    <button class="btn-secondary">Add to Watchlist</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="summary-box">
        <h3>Collection Summary</h3>
        <p>Total Videos: <strong><?php echo count($videoData); ?></strong></p>
        <p>Categories: 
            <?php 
            $categories = array_unique(array_column($videoData, 'category'));
            echo implode(', ', $categories);
            ?>
        </p>
    </div>
</div>

<?php include 'footer.php'; ?>
