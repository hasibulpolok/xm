<?php
require_once 'auth.php'; // Login check

// Allowed types এবং max size define করা
$allowedTypes = ['image/jpeg', 'image/png'];
$maxSize      = 2 * 1024 * 1024; // 2MB in bytes
$uploadDir    = 'uploads/';

// uploads/ folder না থাকলে তৈরি করা
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$uploaded = 0;
$errors   = [];

// প্রতিটি uploaded file process করা
foreach ($_FILES['images']['tmp_name'] as $i => $tmpName) {

    $originalName = $_FILES['images']['name'][$i];
    $fileSize     = $_FILES['images']['size'][$i];
    $fileType     = mime_content_type($tmpName); // Real type check!

    // 1️⃣ Type validation
    if (!in_array($fileType, $allowedTypes)) {
        $errors[] = $originalName . ": শুধু JPG/PNG allowed!";
        continue; // এই file skip করে পরেরটায় যাও
    }

    // 2️⃣ Size validation
    if ($fileSize > $maxSize) {
        $errors[] = $originalName . ": 2MB-এর বেশি হবে না!";
        continue;
    }

    // 3️⃣ Unique filename তৈরি করা
    $ext         = pathinfo($originalName, PATHINFO_EXTENSION);
    $newFilename = uniqid('img_') . '.' . strtolower($ext);
    $destination = $uploadDir . $newFilename;

    // 4️⃣ Temp folder থেকে uploads/ folder-এ move করা
    if (move_uploaded_file($tmpName, $destination)) {
        $uploaded++;
    } else {
        $errors[] = $originalName . ": Upload fail হয়েছে!";
    }
}

// Result দেখানো
echo $uploaded . " টি image upload হয়েছে।";

if (!empty($errors)) {
    foreach ($errors as $err) {
        echo "<p style='color:red'>" . htmlspecialchars($err) . "</p>";
    }
}
?>