<?php
include "config.php";
$result = $conn->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $src = htmlspecialchars($row['image_path'], ENT_QUOTES, 'UTF-8');
        echo '<img src="'.$src.'" alt="Tattoo artwork" class="gallery-slide">';
    }
} else {
    // fallback jika belum ada foto
    echo '<img src="asset/galeri/placeholder.jpg" alt="No image yet" class="gallery-slide active">';
}
?>
