<?php
// Video directory and file list
$dir = 'videos';
$files = array_values(array_diff(scandir($dir), array('.', '..')));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Video Player</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .video-list { margin-bottom: 30px; max-width: 350px; float: left; }
        .video-list li { margin: 8px 0; }
        .video-list li.selected { font-weight: bold; color: #1976d2; }
        .player-container { margin-left: 380px; }
        video { width: 60vw; max-width: 900px; height: auto; margin-top: 20px; display: block; }
        .controls { margin: 10px 0; }
        .filename { font-size: 1.2em; margin-bottom: 10px; }
    </style>
    <script>
        let files = <?php echo json_encode($files); ?>;
        let currentIndex = 0;

        function playVideoAt(index) {
            if (index < 0 || index >= files.length) return;
            currentIndex = index;
            const file = files[index];
            const videoPath = '<?php echo $dir; ?>/' + encodeURIComponent(file);
            const player = document.getElementById('videoPlayer');
            player.src = videoPath;
            player.load();
            player.play();
            document.getElementById('filename').textContent = file;
            updateSelected();
        }

        function playNext() {
            if (currentIndex < files.length - 1) {
                playVideoAt(currentIndex + 1);
            }
        }

        function playPrev() {
            if (currentIndex > 0) {
                playVideoAt(currentIndex - 1);
            }
        }

        function updateSelected() {
            let items = document.querySelectorAll('.video-list li');
            items.forEach((li, idx) => {
                li.classList.toggle('selected', idx === currentIndex);
            });
        }

        window.onload = function() {
            if (files.length > 0) {
                playVideoAt(0);
            }
            // Add event for video end
            document.getElementById('videoPlayer').addEventListener('ended', playNext);
        };
    </script>
</head>
<body>
    <h1>Simple Video Player</h1>
    <div class="video-list">
        <h3>Files</h3>
        <ul>
            <?php foreach ($files as $i => $file): ?>
                <li onclick="playVideoAt(<?php echo $i; ?>)"><?php echo htmlspecialchars($file); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="player-container">
        <div class="filename" id="filename"></div>
        <div class="controls">
            <button onclick="playPrev()">Previous</button>
            <button onclick="playNext()">Next</button>
        </div>
        <video id="videoPlayer" controls>
            <source src="" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
</body>
</html>
