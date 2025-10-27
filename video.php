<?php
require_once 'config.php';
$pageTitle = 'Video';
require_once 'header.php';
?>

<div class="page-header">
    <h1>🎬 Video Library</h1>
    <p class="subtitle">Explore our video content collection</p>
</div>

<div class="stats-bar">
    <div class="stat">
        <strong><?php echo count($videoData); ?></strong>
        <span>Total Videos</span>
    </div>
    <div class="stat">
        <strong><?php 
            $categories = array_unique(array_column($videoData, 'category'));
            echo count($categories); 
        ?></strong>
        <span>Categories</span>
    </div>
</div>

<div class="data-grid">
    <?php foreach ($videoData as $video): ?>
    <div class="data-card">
        <div class="data-card-header">
            <span class="badge video">Video</span>
            <span class="id">#<?php echo $video['id']; ?></span>
        </div>
        <h3><?php echo htmlspecialchars($video['title']); ?></h3>
        <div class="data-details">
            <p><strong>Director:</strong> <?php echo htmlspecialchars($video['director']); ?></p>
            <p><strong>Duration:</strong> <?php echo $video['duration']; ?></p>
            <p><strong>Category:</strong> <span class="tag"><?php echo $video['category']; ?></span></p>
            <p><strong>Release Date:</strong> <?php echo date('F j, Y', strtotime($video['release_date'])); ?></p>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once 'footer.php'; ?>
