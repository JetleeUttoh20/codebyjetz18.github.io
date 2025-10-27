# MediaHub Pro - PHP Data-Based Application

A comprehensive media database application built with PHP featuring separate modular files and a left-side navigation menu.

## 📁 File Structure

```
/vercel/sandbox/
├── config.php       # Database configuration with sample data arrays
├── header.php       # Header component with navigation menu
├── footer.php       # Footer component
├── index.php        # Home page
├── audio.php        # Audio collection page
├── video.php        # Video library page
├── graphics.php     # Graphics gallery page
├── about.php        # About page
├── style.php        # CSS stylesheet (served as PHP)
└── README.md        # This file
```

## 🎯 Features

- **Modular Architecture**: Separate PHP files for each component
- **Left-Side Navigation**: Sticky sidebar menu with active state highlighting
- **Data-Driven**: Uses PHP arrays to store and display media data
- **Responsive Design**: Works on all screen sizes
- **Beautiful UI**: Modern gradient design with smooth transitions

## 📊 Data Structure

The application manages three types of media:

1. **Audio Collection** (3 tracks)
   - Title, Artist, Duration, Genre, Release Date

2. **Video Library** (3 videos)
   - Title, Director, Duration, Category, Release Date

3. **Graphics Gallery** (3 items)
   - Title, Artist, Type, Dimensions, Created Date

## 🚀 How to Run

1. Ensure you have PHP installed on your system
2. Navigate to the project directory
3. Start a PHP development server:
   ```bash
   php -S localhost:8000
   ```
4. Open your browser and visit: `http://localhost:8000`

## 📄 Pages

- **Home** (`index.php`) - Dashboard with overview cards
- **Audio** (`audio.php`) - Browse audio tracks
- **Video** (`video.php`) - Explore video content
- **Graphics** (`graphics.php`) - View graphics collection
- **About** (`about.php`) - Information about the platform

## 🎨 Design Features

- Gradient purple theme
- Card-based layouts
- Hover effects and transitions
- Icon-enhanced navigation
- Statistics displays
- Responsive grid systems

## 🔧 Customization

To add more data, edit the arrays in `config.php`:
- `$audioData` - Add audio tracks
- `$videoData` - Add videos
- `$graphicsData` - Add graphics

To modify styling, edit `style.php`.

## 📝 Notes

- No database required - uses PHP arrays for data storage
- All files are modular and easy to maintain
- CSS is served through PHP for dynamic styling capabilities
- Navigation automatically highlights the active page

---

Built with ❤️ using PHP
