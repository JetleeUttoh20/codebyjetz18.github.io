<?php
header("Content-type: text/css; charset: UTF-8");
?>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    color: #333;
}

.container {
    display: flex;
    min-height: calc(100vh - 80px);
}

/* Sidebar Navigation */
.sidebar {
    width: 280px;
    background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
    color: white;
    padding: 30px 0;
    box-shadow: 4px 0 15px rgba(0, 0, 0, 0.2);
    position: sticky;
    top: 0;
    height: 100vh;
}

.logo {
    padding: 0 25px 30px;
    border-bottom: 2px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 30px;
}

.logo h2 {
    font-size: 28px;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.tagline {
    font-size: 13px;
    color: #bdc3c7;
    font-style: italic;
}

.nav-menu {
    list-style: none;
}

.nav-menu li {
    margin: 5px 0;
}

.nav-menu a {
    display: flex;
    align-items: center;
    padding: 15px 25px;
    color: #ecf0f1;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 16px;
    border-left: 4px solid transparent;
}

.nav-menu a:hover {
    background: rgba(255, 255, 255, 0.1);
    border-left-color: #667eea;
    padding-left: 30px;
}

.nav-menu a.active {
    background: rgba(102, 126, 234, 0.2);
    border-left-color: #667eea;
    font-weight: 600;
}

.nav-menu .icon {
    font-size: 20px;
    margin-right: 12px;
    width: 30px;
    text-align: center;
}

/* Main Content */
.main-content {
    flex: 1;
    padding: 40px;
    background: white;
    margin: 20px;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    overflow-y: auto;
}

.page-header {
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 3px solid #667eea;
}

.page-header h1 {
    font-size: 36px;
    color: #2c3e50;
    margin-bottom: 10px;
}

.subtitle {
    font-size: 18px;
    color: #7f8c8d;
}

/* Dashboard Cards */
.dashboard {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
}

.card-icon {
    font-size: 48px;
    margin-bottom: 15px;
}

.card h3 {
    font-size: 24px;
    margin-bottom: 10px;
}

.card .count {
    font-size: 32px;
    font-weight: bold;
    margin: 15px 0;
}

.card p {
    margin-bottom: 20px;
    opacity: 0.9;
}

.btn {
    display: inline-block;
    padding: 10px 25px;
    background: white;
    color: #667eea;
    text-decoration: none;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn:hover {
    background: #f8f9fa;
    transform: scale(1.05);
}

/* Welcome Section */
.welcome-section {
    background: #f8f9fa;
    padding: 40px;
    border-radius: 12px;
    margin-top: 30px;
}

.welcome-section h2 {
    color: #2c3e50;
    margin-bottom: 20px;
    font-size: 28px;
}

.welcome-section > p {
    color: #555;
    line-height: 1.8;
    margin-bottom: 30px;
    font-size: 16px;
}

.features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.feature {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.feature h4 {
    color: #667eea;
    margin-bottom: 10px;
    font-size: 18px;
}

.feature p {
    color: #666;
    line-height: 1.6;
}

/* Stats Bar */
.stats-bar {
    display: flex;
    gap: 30px;
    margin-bottom: 30px;
    padding: 25px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    color: white;
}

.stat {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.stat strong {
    font-size: 36px;
    display: block;
    margin-bottom: 5px;
}

.stat span {
    font-size: 14px;
    opacity: 0.9;
}

/* Data Grid */
.data-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 25px;
}

.data-card {
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 25px;
    transition: all 0.3s ease;
}

.data-card:hover {
    border-color: #667eea;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.15);
    transform: translateY(-3px);
}

.data-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.badge {
    background: #667eea;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.badge.video {
    background: #e74c3c;
}

.badge.graphics {
    background: #f39c12;
}

.id {
    color: #95a5a6;
    font-size: 14px;
    font-weight: 600;
}

.data-card h3 {
    color: #2c3e50;
    font-size: 20px;
    margin-bottom: 15px;
}

.data-details p {
    margin: 10px 0;
    color: #555;
    font-size: 14px;
}

.data-details strong {
    color: #2c3e50;
}

.tag {
    background: #ecf0f1;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 13px;
    color: #667eea;
    font-weight: 600;
}

/* About Page */
.about-content {
    max-width: 900px;
}

.about-section {
    margin-bottom: 40px;
}

.about-section h2 {
    color: #2c3e50;
    font-size: 28px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #667eea;
}

.about-section p {
    color: #555;
    line-height: 1.8;
    margin-bottom: 15px;
    font-size: 16px;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-top: 20px;
}

.feature-box {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    transition: all 0.3s ease;
}

.feature-box:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    transform: translateY(-5px);
}

.feature-icon {
    font-size: 48px;
    margin-bottom: 15px;
}

.feature-box h3 {
    margin-bottom: 10px;
    font-size: 20px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.stat-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
}

.stat-number {
    font-size: 48px;
    font-weight: bold;
    margin-bottom: 10px;
}

.stat-label {
    font-size: 14px;
    opacity: 0.9;
}

.tech-list {
    list-style: none;
    margin-top: 15px;
}

.tech-list li {
    padding: 12px 0;
    border-bottom: 1px solid #ecf0f1;
    color: #555;
}

.tech-list li:last-child {
    border-bottom: none;
}

.contact-info {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 12px;
    margin-top: 15px;
}

.contact-info p {
    margin: 10px 0;
    font-size: 16px;
}

/* Footer */
.footer {
    background: #2c3e50;
    color: white;
    padding: 25px;
    text-align: center;
}

.footer-content p {
    margin: 8px 0;
}

.footer-tagline {
    font-size: 14px;
    opacity: 0.8;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        flex-direction: column;
    }
    
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }
    
    .main-content {
        margin: 10px;
        padding: 20px;
    }
    
    .dashboard {
        grid-template-columns: 1fr;
    }
    
    .data-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-bar {
        flex-direction: column;
        gap: 15px;
    }
}
