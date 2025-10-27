<?php
require_once 'config.php';
$pageTitle = 'About';
require_once 'header.php';
?>

<div class="page-header">
    <h1>ℹ️ About <?php echo $siteInfo['name']; ?></h1>
    <p class="subtitle">Learn more about our platform</p>
</div>

<div class="about-content">
    <section class="about-section">
        <h2>Our Mission</h2>
        <p>At <?php echo $siteInfo['name']; ?>, we strive to provide a comprehensive and user-friendly platform for managing and exploring multimedia content. Our goal is to make media discovery and organization simple, efficient, and enjoyable.</p>
    </section>
    
    <section class="about-section">
        <h2>What We Offer</h2>
        <div class="features-grid">
            <div class="feature-box">
                <div class="feature-icon">🎵</div>
                <h3>Audio Database</h3>
                <p>A curated collection of audio tracks spanning multiple genres, featuring detailed information about artists, duration, and release dates.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon">🎬</div>
                <h3>Video Library</h3>
                <p>Comprehensive video content ranging from documentaries to tutorials, organized by category with complete metadata.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon">🎨</div>
                <h3>Graphics Gallery</h3>
                <p>Stunning visual designs including digital art, vector graphics, and 3D renders from talented artists worldwide.</p>
            </div>
        </div>
    </section>
    
    <section class="about-section">
        <h2>Platform Statistics</h2>
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-number"><?php echo count($audioData); ?></div>
                <div class="stat-label">Audio Tracks</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo count($videoData); ?></div>
                <div class="stat-label">Videos</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo count($graphicsData); ?></div>
                <div class="stat-label">Graphics</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo count($audioData) + count($videoData) + count($graphicsData); ?></div>
                <div class="stat-label">Total Items</div>
            </div>
        </div>
    </section>
    
    <section class="about-section">
        <h2>Technology</h2>
        <p>This platform is built using modern web technologies:</p>
        <ul class="tech-list">
            <li><strong>PHP</strong> - Server-side scripting for dynamic content</li>
            <li><strong>Modular Architecture</strong> - Separate files for maintainability</li>
            <li><strong>Data-Driven Design</strong> - Structured data arrays for content management</li>
            <li><strong>Responsive Layout</strong> - Optimized for all screen sizes</li>
        </ul>
    </section>
    
    <section class="about-section">
        <h2>Contact Information</h2>
        <p>For inquiries, suggestions, or feedback, please reach out to us:</p>
        <div class="contact-info">
            <p>📧 Email: info@mediahubpro.com</p>
            <p>🌐 Website: www.mediahubpro.com</p>
            <p>📱 Phone: +1 (555) 123-4567</p>
        </div>
    </section>
</div>

<?php require_once 'footer.php'; ?>
