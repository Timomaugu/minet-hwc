<?php
function compressImage($source, $destination, $quality = 75) {
    $image_info = getimagesize($source);
    $mime = @$image_info['mime'];

    // Read EXIF data to fix orientation (only JPEG)
    $exif = function_exists('exif_read_data') && $mime === 'image/jpeg' ? @exif_read_data($source) : null;

    switch ($mime) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($source);
            if (!empty($exif['Orientation'])) {
                switch ($exif['Orientation']) {
                    case 3: $image = imagerotate($image, 180, 0); break;
                    case 6: $image = imagerotate($image, -90, 0); break;
                    case 8: $image = imagerotate($image, 90, 0); break;
                }
            }
            imagejpeg($image, $destination, $quality);
            break;

        case 'image/png':
            $image = imagecreatefrompng($source);
            imagepng($image, $destination, 9 - ($quality / 10));
            break;

        case 'image/gif':
            $image = imagecreatefromgif($source);
            imagegif($image, $destination);
            break;

        default:
            return false;
    }

    imagedestroy($image);
    return true;
}

// Directory to scan
$directory = __DIR__ . '/Witness_Uploads'; // Change this to your actual folder
$directory2 = __DIR__ . '/Compressed_Witness_Uploads'; // Change this to your actual folder

// Minimum size in bytes (2MB)
$minSize = 2 * 1024 * 1024;

$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

// Scan directory
$files = scandir($directory);


foreach ($files as $file) {
    $filePath = $directory . '/' . $file;
    $filePath2 = $directory . '/' . $file;

    // Skip if not a file
    if (!is_file($filePath)) continue;

    // Get file extension
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    // Skip if not in allowed image types
    if (!in_array($ext, $allowedExtensions)) continue;
	
	
	if (filesize($filePath) > $minSize) {
        // Optionally log or echo the file
        echo "Compressing: $file\n";
		
		compressImage($filePath, $filePath2, 20); // Adjust quality as needed
	}
	    
}

?>
