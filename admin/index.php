<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    // Sementara hardcode; bisa diganti tabel users
    if ($username === 'Denny' && $password === 'Tabanan2025') {
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - Loco Ink</title>
  <style>
    body {font-family: Arial, sans-serif; background:#111; color:#eee; display:flex; align-items:center; justify-content:center; height:100vh; margin:0;}
    .card {background:#1e1e1e; padding:24px; border-radius:12px; width:320px; box-shadow:0 10px 30px rgba(0,0,0,.4);}
    h2 {margin:0 0 16px 0; font-weight:700; letter-spacing:.3px;}
    input {width:100%; padding:10px 12px; margin:8px 0; border-radius:8px; border:1px solid #333; background:#121212; color:#fff;}
    button {width:100%; padding:10px 12px; border:none; border-radius:8px; background:#3a3a3a; color:#fff; cursor:pointer;}
    button:hover {background:#555;}
    .err {color:#ff8080; margin:8px 0 0;}
  </style>
</head>
<body>
  <div class="card">
    <h2>Login Admin</h2>
    <?php if (!empty($error)): ?><div class="err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" autocomplete="off">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Masuk</button>
    </form>
  </div>
</body>
</html>
