# Simple Web Video Player

A minimal PHP-based web video player for serving and browsing videos from a local directory. Designed for easy deployment and sharing.

## Features
- Lists all video files in the `videos/` directory
- Click to play any video
- Previous/Next navigation
- Auto-play next video when one ends
- Responsive, clean UI

## Getting Started

### Prerequisites
- PHP 7.0 or newer
- A web server (e.g., Apache, Nginx) or PHP's built-in server

### Installation
1. Clone this repository:
   ```bash
   git clone https://github.com/yourusername/simple-web-video.git
   cd simple-web-video
   ```
2. Add your video files to the `videos/` directory.
3. Start the PHP built-in server (for local testing):
   ```bash
   php -S localhost:8000
   ```
4. Open your browser and go to [http://localhost:8000](http://localhost:8000)

## Usage
- Click any file in the list to play it.
- Use Previous/Next buttons to navigate.
- The next video auto-plays when the current one ends.

## Project Structure
```
index.php         # Main web player
header.php        # Project header and metadata
videos/           # Place your video files here
```

## Customization
- To support more video formats, add them to the `videos/` folder and update the `<source>` type in `index.php` if needed.
- Style the player by editing the CSS in `index.php`.

## License
MIT

## Author
[Your Name](https://github.com/yourusername)
