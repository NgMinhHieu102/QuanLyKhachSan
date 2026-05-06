<?php
// Test script to download image from URL

$image_url = 'https://cf.bstatic.com/xdata/images/hotel/square600/773687784.webp?k=cef2193e292d328795bbc32dce2582d8edebcbd3aeca4be239fa0c72034680ce&o=';

echo "Testing image download from URL...\n\n";
echo "URL: $image_url\n\n";

// Download image from URL with headers
$context = stream_context_create([
  'http' => [
    'method' => 'GET',
    'header' => 'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
    'timeout' => 10
  ],
  'https' => [
    'method' => 'GET',
    'header' => 'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
    'timeout' => 10
  ],
  'ssl' => [
    'verify_peer' => false,
    'verify_peer_name' => false
  ]
]);

echo "Downloading image...\n";
$image_content = @file_get_contents($image_url, false, $context);

if($image_content === false || empty($image_content)){
  echo "ERROR: Failed to download image!\n";
  echo "Error: " . error_get_last()['message'] . "\n";
  exit;
}

echo "✓ Image downloaded successfully!\n";
echo "Size: " . strlen($image_content) . " bytes\n\n";

// Check file size (max 2MB)
if(strlen($image_content) > 2097152){
  echo "ERROR: Image size exceeds 2MB limit!\n";
  exit;
}

echo "✓ Size check passed\n\n";

// Detect image type from content
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime_type = $finfo->buffer($image_content);

echo "MIME Type: $mime_type\n\n";

$allowed_types = [
  'image/jpeg' => 'jpg',
  'image/jpg' => 'jpg',
  'image/png' => 'png',
  'image/webp' => 'webp'
];

if(!isset($allowed_types[$mime_type])){
  echo "ERROR: Invalid image type!\n";
  exit;
}

$ext = $allowed_types[$mime_type];
echo "✓ Image type valid: $ext\n\n";

// Generate random filename
$img_name = 'IMG_'.random_int(11111,99999).'.'.$ext;
$img_path = __DIR__ . '/images/rooms/' . $img_name;

echo "Saving to: $img_path\n";

// Create directory if not exists
$dir = __DIR__ . '/images/rooms/';
if(!is_dir($dir)){
  echo "Creating directory...\n";
  mkdir($dir, 0777, true);
}

// Save image to server
$result = file_put_contents($img_path, $image_content);

if($result !== false && $result > 0){
  echo "✓ Image saved successfully!\n";
  echo "File: $img_name\n";
  echo "Bytes written: $result\n";
  
  // Verify file exists
  if(file_exists($img_path)){
    echo "✓ File verified on disk\n";
    echo "\nSUCCESS! Image downloaded and saved.\n";
  } else {
    echo "ERROR: File not found after save!\n";
  }
} else {
  echo "ERROR: Failed to save image!\n";
  echo "Error: " . error_get_last()['message'] . "\n";
}
?>
