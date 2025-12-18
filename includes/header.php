<?php
require_once __DIR__ . '/../auth.php';
$user = current_user();
// expects $page_title
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= isset($page_title) ? htmlspecialchars($page_title) : 'BuyTix' ?></title>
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
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    />
    <link rel="stylesheet" href="css/styles.css" />
  </head>
  <body class="app-body">
    <div class="layout">
      <header class="topbar border-bottom border-white-10">
        <div
          class="container d-flex align-items-center justify-content-between gap-3 flex-wrap"
        >
          <a class="brand-link text-white" href="index.php">
            <img
              class="brand-logo"
              src="images/Black_and_White_Solid_Icon_Logo__2_-removebg-preview.png"
              alt="BuyTix logo"
            />
            <h2 class="brand-name mb-0">BuyTix</h2>
          </a>

          <div class="flex-grow-1 d-none d-md-flex justify-content-center">
            <div class="search-wrapper w-100" style="max-width: 520px">
              <div class="input-group">
                <span
                  class="input-group-text bg-transparent border-0 text-white-50 ps-3"
                  ><i class="bi bi-search"></i
                ></span>
                <input
                  type="text"
                  class="form-control search-input border-0"
                  placeholder="Tìm kiếm sự kiện..."
                />
              </div>
            </div>
          </div>

          <div class="d-flex align-items-center justify-content-end gap-3">
            <nav class="d-none d-lg-flex align-items-center gap-3">
              <a class="nav-link-custom" href="cart.php">Vé của tôi</a>
              <a class="nav-link-custom" href="user.php">Tài khoản của tôi</a>
            </nav>
            <a class="btn btn-outline-light d-none d-md-inline-flex" href="admin.php">Admin</a>
            <?php if ($user): ?>
              <span class="text-white small d-none d-md-inline"><?= htmlspecialchars($user['name']) ?></span>
              <a class="btn btn-login" href="logout.php">Đăng xuất</a>
            <?php else: ?>
              <a class="btn btn-login" href="login.php">Đăng nhập</a>
            <?php endif; ?>
          </div>
        </div>
      </header>
