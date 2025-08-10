<?php
// Create uploads folder if not exists
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

$lat = $_POST['lat'] ?? 'N/A';
$lon = $_POST['lon'] ?? 'N/A';
$map = $_POST['map'] ?? 'N/A';
$imageData = $_POST['image'] ?? null;

if ($imageData) {
    // Decode image
    $imgData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $imageData));
    $filename = 'uploads/snapshot_' . time() . '.jpg';
    file_put_contents($filename, $imgData);
}

// Save info to log
$log = "Time: " . date("Y-m-d H:i:s") . "\n";
$log .= "Latitude: $lat\n";
$log .= "Longitude: $lon\n";
$log .= "Map: $map\n";
$log .= "Image: $filename\n";
$log .= "--------------------------\n";

file_put_contents("uploads/log.txt", $log, FILE_APPEND);
?>
