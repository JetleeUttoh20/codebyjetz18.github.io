<?php
require_once 'config.php';
$pageTitle = 'Home';
require_once 'header.php';
?>

<div class="page-header">
    <h1>Welcome to <?php echo $siteInfo['name']; ?></h1>
    <p class="subtitle"><?php echo $siteInfo['description']; ?></p>
</div>

<div class="dashboard">
    <div class="card">
        <div class="card-icon">🎵</div>
        <h3>Audio Collection</h3>
        <p class="count"><?php echo count($audioData); ?> Tracks</p>
        <p>Explore our diverse audio library featuring various genres and artists.</p>
        <a href="audio.php" class="btn">View Audio</a>
    </div>
    
    <div class="card">
        <div class="card-icon">🎬</div>
        <h3>Video Library</h3>
        <p class="count"><?php echo count($videoData); ?> Videos</p>
        <p>Discover amazing video content from documentaries to tutorials.</p>
        <a href="video.php" class="btn">View Videos</a>
    </div>
    
    <div class="card">
        <div class="card-icon">🎨</div>
        <h3>Graphics Gallery</h3>
        <p class="count"><?php echo count($graphicsData); ?> Items</p>
        <p>Browse stunning graphics, digital art, and design portfolios.</p>
        <a href="graphics.php" class="btn">View Graphics</a>
    </div>
</div>

<div class="welcome-section">
    <h2>About Our Platform</h2>
    <p>MediaHub Pro is your comprehensive media database solution. We provide a centralized platform to manage and explore audio tracks, video content, and graphic designs. Our intuitive interface makes it easy to browse through our extensive collection.</p>
    <div class="features">
        <div class="feature">
            <h4>📊 Organized Data</h4>
            <p>All media content is systematically organized for easy access</p>
        </div>
        <div class="feature">
            <h4>🔍 Easy Navigation</h4>
            <p>Simple left-side menu for quick navigation between sections</p>
        </div>
        <div class="feature">
            <h4>📱 Responsive Design</h4>
            <p>Works seamlessly across all devices and screen sizes</p>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
