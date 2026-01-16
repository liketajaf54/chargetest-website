<?php
header('Content-Type: image/jpeg');
header('Cache-Control: public, max-age=86400');
header('Access-Control-Allow-Origin: *');

$images = [
    'wireless' => 'https://images.pexels.com/photos/4526407/pexels-photo-4526407.jpeg?auto=compress&cs=tinysrgb&w=800',
    'usbc' => 'https://images.pexels.com/photos/4195325/pexels-photo-4195325.jpeg?auto=compress&cs=tinysrgb&w=800',
    'usbc2' => 'https://images.pexels.com/photos/4195326/pexels-photo-4195326.jpeg?auto=compress&cs=tinysrgb&w=800',
    'car' => 'https://images.pexels.com/photos/3945683/pexels-photo-3945683.jpeg?auto=compress&cs=tinysrgb&w=800',
    'power' => 'https://images.pexels.com/photos/4386370/pexels-photo-4386370.jpeg?auto=compress&cs=tinysrgb&w=800'
];

$id = isset($_GET['id']) ? $_GET['id'] : 'wireless';

if (!isset($images[$id])) {
    http_response_code(404);
    exit;
}

$url = $images[$id];
$cacheDir = __DIR__ . '/cache';
$cacheFile = $cacheDir . '/' . $id . '.jpg';

if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0755, true);
}

if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 86400) {
    readfile($cacheFile);
    exit;
}

$context = stream_context_create([
    'http' => [
        'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36\r\n" .
                    "Accept: image/webp,image/apng,image/*,*/*;q=0.8\r\n" .
                    "Referer: https://www.pexels.com/\r\n"
    ]
]);

$imageData = @file_get_contents($url, false, $context);

if ($imageData !== false) {
    file_put_contents($cacheFile, $imageData);
    echo $imageData;
} else {
    $placeholder = imagecreatetruecolor(800, 600);
    $bgColor = imagecolorallocate($placeholder, 30, 30, 50);
    $textColor = imagecolorallocate($placeholder, 233, 69, 96);
    imagefill($placeholder, 0, 0, $bgColor);
    imagestring($placeholder, 5, 350, 290, 'ChargeTest', $textColor);
    imagejpeg($placeholder);
    imagedestroy($placeholder);
}
