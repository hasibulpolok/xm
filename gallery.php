<?php
require_once 'auth.php'; // Login check

$uploadDir  = 'uploads/';
$allowedExt = ['jpg', 'jpeg', 'png'];

// scandir() দিয়ে সব file-এর নাম পাওয়া
$allFiles = scandir($uploadDir);

// শুধু image file filter করা
$images = array_filter($allFiles, function($file) use ($allowedExt) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    return in_array($ext, $allowedExt);
});
?>

<!DOCTYPE html>
<html>
<head>
  <style>
    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 16px;
    }
    .gallery img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
    }
  </style>
</head>
<body>

<h2>📸 My Gallery (<?php echo count($images); ?> photos)</h2>

<?php if (empty($images)): ?>
  <p>কোনো image নেই! <a href="upload.html">Upload করুন</a></p>
<?php else: ?>

  <div class="gallery">

    <?php foreach ($images as $image): ?>
    
      <div class="photo-card">
        <img
          src="<?= htmlspecialchars($uploadDir . $image) ?>"
          alt="<?= htmlspecialchars($image) ?>"
          loading="lazy">
        <p><?= htmlspecialchars($image) ?></p>
      </div>

    <?php endforeach; ?>
    
  </div>

<?php endif; ?>

</body>
</html>