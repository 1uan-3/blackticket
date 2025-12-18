<?php
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/auth.php';
require_admin();

$users = $pdo->query("SELECT id,name,email,role,status,avatar_url,created_at FROM users ORDER BY created_at DESC LIMIT 100")->fetchAll();

function user_badge(string $role): array {
    $map = [
        'admin' => ['badge bg-primary bg-opacity-25 text-white', 'Quản trị viên'],
        'organizer' => ['badge bg-warning bg-opacity-25 text-warning', 'Ban tổ chức'],
        'customer' => ['badge bg-info bg-opacity-25 text-info', 'Khách hàng'],
    ];
    return $map[$role] ?? ['badge bg-secondary bg-opacity-25 text-secondary', ucfirst($role)];
}
function status_label(string $status): array {
    $map = [
        'active' => ['badge bg-success bg-opacity-25 text-success', 'Hoạt động'],
        'locked' => ['badge bg-danger bg-opacity-25 text-danger', 'Đã khóa'],
    ];
    return $map[$status] ?? ['badge bg-secondary bg-opacity-25 text-secondary', ucfirst($status)];
}
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BuyTix Admin - Quản lý người dùng</title>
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
    <link rel="stylesheet" href="css/styles.css" />
  </head>
  <body class="app-body admin-layout">
    <div class="admin-wrapper">
      <aside class="admin-sidebar">
        <div class="d-flex align-items-center gap-2 mb-4">
          <div
            class="admin-logo"
            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBS_eSTnIkOtTHDjcRpqeBMigV4lxaUF1CeXfN04fX46ksVKMwxDR_mLLZEUxlcNZU4VQfwkLbRxe9P6a0lNLdQgYUAB4ikh-VEHW8W-u4b0qaX4JiXvVuUmJjfMgBJ5DMBrkG266jP3q7bHp3HSPBky2N1hFn7eLoagVdItR_QxRvLfv8L-ij2E4w4yfiiEwbVNZZUQ1IYs1vDWGzebqU7_WIPLqQY4neb2_a79SFy5ZtUjQEklsYknaIpHvbcCa6MNFFsW7QSEgTJ');"
          ></div>
          <div>
            <p class="text-white fw-bold mb-0">BuyTix Admin</p>
            <small class="text-muted">Management Console</small>
          </div>
        </div>

        <nav class="admin-nav d-flex flex-column gap-1">
          <a class="admin-nav-link" href="admin.php"><i class="bi bi-speedometer2"></i> Tổng quan</a>
          <a class="admin-nav-link" href="admin-event.php"><i class="bi bi-calendar2-event"></i> Quản lý sự kiện</a>
          <a class="admin-nav-link" href="admin-cart.php"><i class="bi bi-receipt"></i> Quản lý vé</a>
          <a class="admin-nav-link active" href="admin-user.php"><i class="bi bi-people"></i> Quản lý người dùng</a>
        </nav>

        <div class="admin-user d-flex align-items-center gap-2 mt-auto">
          <div>
            <p class="text-white fw-semibold mb-0">Admin BuyTix</p>
            <small class="text-muted">admin@BuyTix.vn</small>
          </div>
        </div>
      </aside>

      <main class="admin-main">
        <header class="admin-header d-flex align-items-center justify-content-between flex-wrap gap-3">
          <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-light btn-sm d-md-none">
              <i class="bi bi-list"></i>
            </button>
            <div>
              <h1 class="h5 text-white mb-0">Quản lý người dùng</h1>
              <small class="text-muted">Danh sách thành viên hệ thống</small>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="search-wrapper small">
              <div class="input-group">
                <span class="input-group-text bg-transparent border-0 text-white-50 ps-3"
                  ><i class="bi bi-search"></i
                ></span>
                <input type="text" class="form-control search-input border-0" placeholder="Tìm theo tên, email..." />
              </div>
            </div>
            <button class="btn btn-outline-light btn-sm"><i class="bi bi-cloud-download"></i> Xuất</button>
            <button class="btn btn-accent btn-sm fw-bold d-flex align-items-center gap-2">
              <i class="bi bi-plus-lg"></i> Thêm người dùng
            </button>
          </div>
        </header>

        <div class="admin-content">
          <div class="admin-card">
            <div class="table-responsive">
              <table class="table table-dark table-borderless align-middle mb-0">
                <thead class="text-muted small text-uppercase">
                  <tr>
                    <th>Người dùng</th>
                    <th>Vai trò</th>
                    <th>Ngày tham gia</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                  </tr>
                </thead>
                <tbody class="text-white">
                  <?php foreach ($users as $user): [$roleCls,$roleLabel] = user_badge($user['role']); [$stCls,$stLabel] = status_label($user['status']); ?>
                    <tr>
                      <td>
                        <div class="d-flex align-items-center gap-2">
                          <div>
                            <p class="mb-0 fw-semibold"><?= htmlspecialchars($user['name']) ?></p>
                            <small class="text-muted"><?= htmlspecialchars($user['email']) ?></small>
                          </div>
                        </div>
                      </td>
                      <td><span class="<?= $roleCls ?>"><?= $roleLabel ?></span></td>
                      <td class="text-muted"><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                      <td><span class="<?= $stCls ?>"><?= $stLabel ?></span></td>
                      <td class="text-end">
                        <div class="btn-group btn-group-sm">
                          <button class="btn btn-outline-light" disabled><i class="bi bi-pencil"></i></button>
                          <button class="btn btn-outline-danger" disabled><i class="bi bi-lock"></i></button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>

