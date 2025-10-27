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
    background: linear-gradient(45deg, #667eea, #764ba2);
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

/* Dashboard Stats */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    font-size: 48px;
    margin-bottom: 15px;
}

.stat-card h3 {
    font-size: 20px;
    margin-bottom: 10px;
}

.stat-number {
    font-size: 42px;
    font-weight: bold;
    margin: 15px 0;
}

.btn-link {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 25px;
    background: white;
    color: #667eea;
    text-decoration: none;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-link:hover {
    background: #f8f9fa;
    transform: scale(1.05);
}

/* Recent Sections */
.recent-section {
    margin-bottom: 40px;
}

.recent-section h2 {
    font-size: 26px;
    color: #2c3e50;
    margin-bottom: 20px;
    padding-left: 15px;
    border-left: 5px solid #667eea;
}

.items-preview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.preview-card {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 10px;
    border-left: 4px solid #667eea;
    transition: all 0.3s ease;
}

.preview-card:hover {
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transform: translateX(5px);
}

.preview-card h4 {
    font-size: 20px;
    color: #2c3e50;
    margin-bottom: 12px;
}

.preview-card p {
    color: #555;
    margin: 8px 0;
    font-size: 15px;
}

/* Content Section */
.content-section {
    margin-top: 30px;
}

.items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.item-card {
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 25px;
    transition: all 0.3s ease;
}

.item-card:hover {
    border-color: #667eea;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    transform: translateY(-3px);
}

.item-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f1f3f5;
}

.item-header h3 {
    font-size: 22px;
    color: #2c3e50;
    flex: 1;
}

.badge {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.item-details {
    margin-bottom: 20px;
}

.item-details p {
    margin: 10px 0;
    color: #555;
    font-size: 15px;
}

.item-footer {
    display: flex;
    gap: 10px;
}

.btn-primary, .btn-secondary {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-secondary {
    background: #f8f9fa;
    color: #667eea;
    border: 2px solid #667eea;
}

.btn-secondary:hover {
    background: #667eea;
    color: white;
}

/* Summary Box */
.summary-box {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 30px;
    border-radius: 12px;
    border-left: 5px solid #667eea;
}

.summary-box h3 {
    font-size: 24px;
    color: #2c3e50;
    margin-bottom: 15px;
}

.summary-box p {
    font-size: 16px;
    color: #555;
    margin: 10px 0;
}

/* About Page */
.about-content {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.about-card {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 12px;
    border-left: 5px solid #667eea;
}

.about-card h2 {
    font-size: 26px;
    color: #2c3e50;
    margin-bottom: 15px;
}

.about-card p {
    font-size: 16px;
    color: #555;
    line-height: 1.8;
    margin: 10px 0;
}

.feature-list {
    list-style: none;
    padding-left: 0;
}

.feature-list li {
    padding: 12px 0;
    color: #555;
    font-size: 16px;
    border-bottom: 1px solid #dee2e6;
}

.feature-list li:last-child {
    border-bottom: none;
}

.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.stat-item {
    text-align: center;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
}

.stat-item h3 {
    font-size: 36px;
    color: #667eea;
    margin-bottom: 8px;
}

.stat-item p {
    font-size: 14px;
    color: #7f8c8d;
    text-transform: uppercase;
    font-weight: 600;
}

/* Footer */
.footer {
    background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
    color: white;
    padding: 25px;
    text-align: center;
    margin-top: auto;
}

.footer-content p {
    margin: 8px 0;
    font-size: 14px;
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
    
    .stats-grid,
    .items-grid {
        grid-template-columns: 1fr;
    }
    
    .page-header h1 {
        font-size: 28px;
    }
}
