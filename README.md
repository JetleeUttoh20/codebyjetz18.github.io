# MediaHub Pro - PHP Data-Based Application

A unique data-based website built with PHP featuring separate modular components and a left-side navigation menu.

## 📁 File Structure

```
/vercel/sandbox/
├── config.php       # Database configuration with sample data arrays
├── header.php       # Header component with navigation menu
├── footer.php       # Footer component
├── home.php         # Home page with dashboard
├── audio.php        # Audio collection page
├── video.php        # Video collection page
├── graphics.php     # Graphics collection page
├── about.php        # About page
├── style.php        # CSS stylesheet (served as PHP)
└── README.md        # This file
```

## 🎯 Features

- **Modular Architecture**: Separate PHP files for each component (header, footer, pages)
- **Left-Side Navigation**: Sticky sidebar with active page highlighting
- **Data-Based System**: Uses PHP arrays to store and manage data
- **Responsive Design**: Mobile-friendly layout
- **Beautiful UI**: Modern gradient design with smooth transitions
- **Three Content Types**:
  - 🎵 Audio Collection (music tracks)
  - 🎬 Video Collection (video content)
  - 🎨 Graphics Collection (visual designs)

## 🚀 How to Use

1. **Start a PHP Server**:
   ```bash
   php -S localhost:8000
   ```

2. **Access the Application**:
   Open your browser and navigate to:
   ```
   http://localhost:8000/home.php
   ```

3. **Navigate Through Pages**:
   - Use the left sidebar to navigate between pages
   - Click on Home, Audio, Video, Graphics, or About

## 📊 Data Structure

The application uses PHP arrays to store data in `config.php`:

- **$audioData**: Array of audio tracks with artist, genre, duration
- **$videoData**: Array of videos with director, category, duration
- **$graphicsData**: Array of graphics with artist, type, dimensions
- **$siteInfo**: Site configuration and contact information

## 🎨 Design Features

- **Gradient Backgrounds**: Purple/blue gradient theme
- **Card-Based Layout**: Clean card design for content display
- **Hover Effects**: Interactive elements with smooth transitions
- **Active Navigation**: Current page highlighted in sidebar
- **Icon Integration**: Emoji icons for visual appeal
- **Responsive Grid**: Auto-adjusting grid layouts

## 📄 Page Descriptions

### Home (home.php)
- Dashboard with statistics
- Quick overview of all content types
- Recent items preview

### Audio (audio.php)
- Complete audio track listing
- Genre badges
- Play and playlist buttons

### Video (video.php)
- Video collection display
- Category badges
- Watch and watchlist buttons

### Graphics (graphics.php)
- Graphics gallery
- Type badges
- View and download buttons

### About (about.php)
- Company information
- Mission statement
- Statistics overview
- Contact details

## 🔧 Customization

To add more data, edit `config.php` and add items to the arrays:

```php
$audioData[] = [
    'id' => 4,
    'title' => 'New Track',
    'artist' => 'Artist Name',
    'duration' => '3:30',
    'genre' => 'Pop',
    'release_date' => '2024-10-27'
];
```

## 💡 Technical Details

- **PHP Version**: Compatible with PHP 7.0+
- **No Database Required**: Uses in-memory arrays
- **CSS via PHP**: Dynamic stylesheet served through PHP
- **Modular Components**: Easy to maintain and extend
- **No External Dependencies**: Pure PHP and CSS

## 🌐 Browser Compatibility

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers

---

**Created**: October 2025  
**Version**: 1.0.0  
**License**: Open Source
