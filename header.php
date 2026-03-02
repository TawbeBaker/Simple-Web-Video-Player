<?php
// Simple Web Video Player
// Author: [Your Name]
// License: MIT
// See README.md for usage instructions

$dir = 'videos';
$files = array_values(array_diff(scandir($dir), array('.', '..')));
?>
