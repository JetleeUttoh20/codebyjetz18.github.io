<?php
include 'config.php';
$pageTitle = 'Graphics';
include 'header.php';
?>

<div class="page-header">
    <h1>🎨 Graphics Collection</h1>
    <p class="subtitle">Explore stunning visual designs</p>
</div>

<div class="content-section">
    <div class="items-grid">
        <?php foreach ($graphicsData as $graphic): ?>
            <div class="item-card">
                <div class="item-header">
                    <h3><?php echo $graphic['title']; ?></h3>
                    <span class="badge"><?php echo $graphic['type']; ?></span>
                </div>
                <div class="item-details">
                    <p><strong>Artist:</strong> <?php echo $graphic['artist']; ?></p>
                    <p><strong>Dimensions:</strong> <?php echo $graphic['dimensions']; ?></p>
                    <p><strong>Created:</strong> <?php echo date('F j, Y', strtotime($graphic['created_date'])); ?></p>
                </div>
                <div class="item-footer">
                    <button class="btn-primary">View</button>
                    <button class="btn-secondary">Download</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="summary-box">
        <h3>Collection Summary</h3>
        <p>Total Graphics: <strong><?php echo count($graphicsData); ?></strong></p>
        <p>Types: 
            <?php 
            $types = array_unique(array_column($graphicsData, 'type'));
            echo implode(', ', $types);
            ?>
        </p>
    </div>
</div>

<?php include 'footer.php'; ?>
