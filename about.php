<?php
include 'config.php';
$pageTitle = 'About';
include 'header.php';
?>

<div class="page-header">
    <h1>ℹ️ About Us</h1>
    <p class="subtitle">Learn more about <?php echo $siteInfo['name']; ?></p>
</div>

<div class="content-section">
    <div class="about-content">
        <div class="about-card">
            <h2>Our Mission</h2>
            <p>
                <?php echo $siteInfo['name']; ?> is dedicated to providing a comprehensive and 
                user-friendly platform for managing and exploring multimedia content. We believe 
                in making media accessible, organized, and enjoyable for everyone.
            </p>
        </div>
        
        <div class="about-card">
            <h2>What We Offer</h2>
            <ul class="feature-list">
                <li><strong>Audio Library:</strong> Extensive collection of music tracks across various genres</li>
                <li><strong>Video Content:</strong> Curated selection of videos from documentaries to entertainment</li>
                <li><strong>Graphics Gallery:</strong> Professional designs and visual artwork</li>
                <li><strong>Easy Navigation:</strong> Intuitive interface for seamless browsing</li>
            </ul>
        </div>
        
        <div class="about-card">
            <h2>Our Statistics</h2>
            <div class="stats-row">
                <div class="stat-item">
                    <h3><?php echo count($audioData); ?></h3>
                    <p>Audio Tracks</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo count($videoData); ?></h3>
                    <p>Videos</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo count($graphicsData); ?></h3>
                    <p>Graphics</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo count($audioData) + count($videoData) + count($graphicsData); ?></h3>
                    <p>Total Items</p>
                </div>
            </div>
        </div>
        
        <div class="about-card">
            <h2>Contact Information</h2>
            <p><strong>Email:</strong> <?php echo $siteInfo['email']; ?></p>
            <p><strong>Phone:</strong> <?php echo $siteInfo['phone']; ?></p>
            <p><strong>Tagline:</strong> <?php echo $siteInfo['tagline']; ?></p>
        </div>
        
        <div class="about-card">
            <h2>Technology</h2>
            <p>
                This platform is built using PHP with a modular architecture, featuring 
                separate components for header, footer, navigation, and content pages. 
                The data is managed through structured arrays, making it easy to maintain 
                and expand.
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
