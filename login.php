<?php
require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirect = $_POST['redirect'] ?? 'index.php';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        login_user($user);
        header("Location: " . ($redirect ?: 'index.php'));
        exit;
    } else {
        $error = 'Email hoặc mật khẩu không đúng';
    }
}
$redirect = $_GET['redirect'] ?? ($_POST['redirect'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng nhập - BuyTix</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;700&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    />
    <link rel="stylesheet" href="css/styles.css" />
  </head>
  <body class="app-body login-body d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="login-card">
      <h2 class="text-white fw-bold mb-3">Đăng nhập</h2>
      <?php if ($error): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="post">
        <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>" />
        <div class="mb-3">
          <label class="form-label text-white small">Email</label>
          <input type="email" class="form-control" name="email" required />
        </div>
        <div class="mb-3">
          <label class="form-label text-white small">Mật khẩu</label>
          <input type="password" class="form-control" name="password" required />
        </div>
        <div class="d-grid gap-2">
          <button class="btn btn-accent fw-bold" type="submit">Đăng nhập</button>
          <a class="btn btn-outline-light" href="register.php">Tạo tài khoản mới</a>
        </div>
      </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

