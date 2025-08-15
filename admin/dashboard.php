<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
include "../config.php";
$result = $conn->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Loco Ink</title>
  <style>
    body {font-family: Arial, sans-serif; background:#0f0f0f; color:#eee; margin:0; min-height:100vh;}
    header {display:flex; align-items:center; justify-content:space-between; padding:16px 20px; background:#121212; position:sticky; top:0;}
    .grid {display:grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap:16px; padding:20px;}
    .card {background:#171717; border:1px solid #2a2a2a; border-radius:12px; overflow:hidden;}
    .card img {width:100%; height:140px; object-fit:cover; display:block;}
    .card .act {display:flex; justify-content:space-between; padding:8px 10px; align-items:center;}
    .btn {background:#2b2b2b; color:#fff; border:none; border-radius:8px; padding:8px 12px; cursor:pointer; text-decoration:none; display:inline-block;}
    .btn:hover {background:#3b3b3b;}
    form.upload {padding:20px; border:2px dashed #2a2a2a; margin:20px; border-radius:12px; background:#121212;}
    input[type=file] {color:#ccc;}
    footer {text-align:center; padding:20px; color:#777;}
  </style>
</head>
<body>
  <header>
    <div><strong>Dashboard Admin</strong></div>
    <nav>
      <a class="btn" href="logout.php">Logout</a>
    </nav>
  </header>

  <form class="upload" action="upload.php" method="POST" enctype="multipart/form-data">
    <label>Upload foto ke galeri:</label><br><br>
    <input type="file" name="photos[]" accept="image/*" multiple required>
    <button class="btn" type="submit">Upload</button>
</form>


  <section>
    <div class="grid">
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="card">
            <img src="../<?= htmlspecialchars($row['image_path']) ?>" alt="">
            <div class="act">
              <small>#<?= (int)$row['id'] ?></small>
              <a class="btn" href="delete.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Hapus foto ini?')">Hapus</a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p style="padding:0 20px;">Belum ada foto.</p>
      <?php endif; ?>
    </div>
  </section>
  <footer>Loco Ink</footer>
</body>
</html>
