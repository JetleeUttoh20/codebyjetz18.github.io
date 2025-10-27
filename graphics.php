<?php
require_once 'config.php';
$pageTitle = 'Graphics';
require_once 'header.php';
?>

<div class="page-header">
    <h1>🎨 Graphics Gallery</h1>
    <p class="subtitle">Discover stunning visual designs</p>
</div>

<div class="stats-bar">
    <div class="stat">
        <strong><?php echo count($graphicsData); ?></strong>
        <span>Total Items</span>
    </div>
    <div class="stat">
        <strong><?php 
            $types = array_unique(array_column($graphicsData, 'type'));
            echo count($types); 
        ?></strong>
        <span>Types</span>
    </div>
</div>

<div class="data-grid">
    <?php foreach ($graphicsData as $graphic): ?>
    <div class="data-card">
        <div class="data-card-header">
            <span class="badge graphics">Graphics</span>
            <span class="id">#<?php echo $graphic['id']; ?></span>
        </div>
        <h3><?php echo htmlspecialchars($graphic['title']); ?></h3>
        <div class="data-details">
            <p><strong>Artist:</strong> <?php echo htmlspecialchars($graphic['artist']); ?></p>
            <p><strong>Type:</strong> <span class="tag"><?php echo $graphic['type']; ?></span></p>
            <p><strong>Dimensions:</strong> <?php echo $graphic['dimensions']; ?></p>
            <p><strong>Created:</strong> <?php echo date('F j, Y', strtotime($graphic['created_date'])); ?></p>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once 'footer.php'; ?>
