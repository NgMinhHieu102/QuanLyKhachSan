<?php
$image_url = 'https://cf.bstatic.com/xdata/images/hotel/square600/428631742.webp?k=475852e4d7c2ac2199156647ce061279f4ba30dfa63f4220ca8162ff32e4c31d&o=';

echo "Testing URL: $image_url\n\n";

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

echo "Downloading...\n";
$image_content = @file_get_contents($image_url, false, $context);

if($image_content === false || empty($image_content)){
  echo "ERROR: Failed to download!\n";
  $error = error_get_last();
  if($error) {
    echo "Error: " . $error['message'] . "\n";
  }
  exit;
}

echo "✓ Downloaded: " . strlen($image_content) . " bytes\n";

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime_type = $finfo->buffer($image_content);
echo "✓ MIME type: $mime_type\n";

echo "\nSUCCESS! URL is valid and downloadable.\n";
?>
