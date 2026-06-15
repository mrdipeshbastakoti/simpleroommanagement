<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function old($key, $default = "") {
    return isset($_POST[$key]) ? e($_POST[$key]) : e($default);
}

function uploadRoomImage($fieldName) {
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]["error"] === UPLOAD_ERR_NO_FILE) {
        return ["image" => null, "thumb" => null, "error" => null];
    }

    if ($_FILES[$fieldName]["error"] !== UPLOAD_ERR_OK) {
        return ["image" => null, "thumb" => null, "error" => "Image upload failed"];
    }

    $maxSize = 2 * 1024 * 1024;
    if ($_FILES[$fieldName]["size"] > $maxSize) {
        return ["image" => null, "thumb" => null, "error" => "Image must be less than 2MB"];
    }

    $tmp = $_FILES[$fieldName]["tmp_name"];
    $original = $_FILES[$fieldName]["name"];
    $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    $allowedExts = ["jpg", "jpeg", "png"];
    $allowedTypes = ["image/jpeg", "image/png"];
    $mime = mime_content_type($tmp);

    if (!in_array($extension, $allowedExts) || !in_array($mime, $allowedTypes)) {
        return ["image" => null, "thumb" => null, "error" => "Only JPG and PNG images are allowed"];
    }

    $uploadDir = dirname(__DIR__) . "/uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $baseName = uniqid("room_", true);
    $fileName = $baseName . "." . $extension;
    $destination = $uploadDir . $fileName;
    $relativeImage = "uploads/" . $fileName;

    if (!move_uploaded_file($tmp, $destination)) {
        return ["image" => null, "thumb" => null, "error" => "Could not save uploaded image"];
    }

    $thumbName = "thumb_" . $baseName . ".jpg";
    $thumbDestination = $uploadDir . $thumbName;
    $relativeThumb = "uploads/" . $thumbName;

    if (createThumbnail($destination, $thumbDestination, $mime, 150, 150)) {
        return ["image" => $relativeImage, "thumb" => $relativeThumb, "error" => null];
    }

    return ["image" => $relativeImage, "thumb" => $relativeImage, "error" => null];
}

function createThumbnail($sourcePath, $destinationPath, $mime, $maxWidth, $maxHeight) {
    if (!function_exists("imagecreatetruecolor")) {
        return false;
    }

    $info = getimagesize($sourcePath);
    if (!$info) {
        return false;
    }

    $sourceWidth = $info[0];
    $sourceHeight = $info[1];

    if ($mime === "image/jpeg") {
        $sourceImage = imagecreatefromjpeg($sourcePath);
    } elseif ($mime === "image/png") {
        $sourceImage = imagecreatefrompng($sourcePath);
    } else {
        return false;
    }

    if (!$sourceImage) {
        return false;
    }

    $ratio = min($maxWidth / $sourceWidth, $maxHeight / $sourceHeight);
    $newWidth = (int)($sourceWidth * $ratio);
    $newHeight = (int)($sourceHeight * $ratio);

    $thumb = imagecreatetruecolor($newWidth, $newHeight);
    imagecopyresampled($thumb, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $sourceWidth, $sourceHeight);

    $saved = imagejpeg($thumb, $destinationPath, 85);
    imagedestroy($sourceImage);
    imagedestroy($thumb);

    return $saved;
}
?>
