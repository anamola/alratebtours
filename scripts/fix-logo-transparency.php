<?php

$src = dirname(__DIR__) . '/public/front/rateb/logo-source.jpg';
$original = dirname(__DIR__) . '/public/front/rateb/logo.png';

// Restore from assets if source missing
if (!file_exists($src)) {
    $asset = 'C:/Users/Zuki/.cursor/projects/d-alrateb-alratebtours/assets/c__Users_Zuki_AppData_Roaming_Cursor_User_workspaceStorage_b4db5ed91f116f4a54c23fe78777e66e_images_logo-fc6f86a7-d16c-43b6-9a92-a6067a19ed68.png';
    if (file_exists($asset)) {
        copy($asset, $src);
    }
}

$img = @imagecreatefromjpeg($src) ?: @imagecreatefrompng($src);
if (!$img) {
    fwrite(STDERR, "Cannot load logo source\n");
    exit(1);
}

$width = imagesx($img);
$height = imagesy($img);
$output = imagecreatetruecolor($width, $height);
imagesavealpha($output, true);
imagealphablending($output, false);
$transparent = imagecolorallocatealpha($output, 0, 0, 0, 127);
imagefill($output, 0, 0, $transparent);

// Copy all pixels first
for ($x = 0; $x < $width; $x++) {
    for ($y = 0; $y < $height; $y++) {
        $rgb = imagecolorat($img, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        $color = imagecolorallocatealpha($output, $r, $g, $b, 0);
        imagesetpixel($output, $x, $y, $color);
    }
}

// Flood-fill remove background black from edges
$visited = array_fill(0, $width * $height, false);
$queue = [];

foreach ([[0,0],[$width-1,0],[0,$height-1],[$width-1,$height-1]] as [$sx, $sy]) {
    $queue[] = [$sx, $sy];
}

while ($queue) {
    [$x, $y] = array_shift($queue);
    if ($x < 0 || $y < 0 || $x >= $width || $y >= $height) continue;
    $idx = $y * $width + $x;
    if ($visited[$idx]) continue;
    $visited[$idx] = true;

    $rgb = imagecolorat($output, $x, $y);
    $r = ($rgb >> 16) & 0xFF;
    $g = ($rgb >> 8) & 0xFF;
    $b = $rgb & 0xFF;

    if ($r <= 35 && $g <= 35 && $b <= 35) {
        imagesetpixel($output, $x, $y, $transparent);
        $queue[] = [$x+1,$y];
        $queue[] = [$x-1,$y];
        $queue[] = [$x,$y+1];
        $queue[] = [$x,$y-1];
    }
}

$dest = dirname(__DIR__) . '/public/front/rateb/logo.png';
imagepng($output, $dest);
imagedestroy($img);
imagedestroy($output);

echo "Logo background removed via flood fill.\n";
