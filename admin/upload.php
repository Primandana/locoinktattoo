<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
include "../config.php";

// Pastikan file ada
if (!isset($_FILES['photos'])) {
    header("Location: dashboard.php");
    exit();
}

$targetDir = "../asset/galeri/";
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

$allowedExt = ['jpg', 'jpeg', 'png', 'webp'];

foreach ($_FILES['photos']['name'] as $key => $name) {
    if ($_FILES['photos']['error'][$key] === UPLOAD_ERR_OK) {
        $fileExt = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedExt)) {
            // Lewati file yang tidak sesuai format
            continue;
        }

        $fileName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $fileExt;
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['photos']['tmp_name'][$key], $targetFile)) {
            $pathForDB = "asset/galeri/" . $fileName;
            $stmt = $conn->prepare("INSERT INTO gallery (image_path) VALUES (?)");
            $stmt->bind_param("s", $pathForDB);
            $stmt->execute();
        }
    }
}

header("Location: dashboard.php");
exit();
?>
