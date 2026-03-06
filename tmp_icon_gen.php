<?php

$sizes = [72, 96, 128, 144, 152, 192, 384, 512];
$dir = 'd:\xampp\htdocs\society_pwa\public\icons\\';

if (!file_exists($dir)) {
    mkdir($dir, 0777, true);
}

foreach ($sizes as $size) {
    $image = imagecreate($size, $size);
    $bgColor = imagecolorallocate($image, 67, 56, 202); // Indigo-600
    $textColor = imagecolorallocate($image, 255, 255, 255);
    
    // Draw a border and the letter "S" 
    imagerectangle($image, 0, 0, $size - 1, $size - 1, $bgColor);
    
    // Choose font size based on image size (approximate)
    $fontId = 5; 
    $char = 'S';
    $charWidth = imagefontwidth($fontId) * strlen($char);
    $charHeight = imagefontheight($fontId);
    
    $x = ($size - $charWidth) / 2;
    $y = ($size - $charHeight) / 2;
    
    imagestring($image, $fontId, $x, $y, $char, $textColor);
    
    imagepng($image, $dir . 'icon-' . $size . 'x' . $size . '.png');
    imagedestroy($image);
    echo "Generated icon-{$size}x{$size}.png\n";
}
