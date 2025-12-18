<?php
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/auth.php';
require_admin();

$orders = $pdo->query("
  SELECT o.*, u.name AS customer_name, u.email AS customer_email, e.title AS event_title
  FROM orders o
  LEFT JOIN users u ON u.id = o.user_id
  LEFT JOIN events e ON e.id = o.event_id
  ORDER BY o.created_at DESC
  LIMIT 50
")->fetchAll();

function order_badge(string $status): array {
    $map = [
        'paid' => ['badge bg-success bg-opacity-25 text-success', 'Thành công'],
        'pending' => ['badge bg-warning bg-opacity-25 text-warning', 'Chờ thanh toán'],
        'cancelled' => ['badge bg-danger bg-opacity-25 text-danger', 'Đã hủy'],
        'refunded' => ['badge bg-info bg-opacity-25 text-info', 'Hoàn tiền'],
    ];
    return $map[$status] ?? ['badge bg-secondary bg-opacity-25 text-secondary', ucfirst($status)];
}
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BuyTix Admin - Quản lý vé</title>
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
          <a class="admin-nav-link active" href="admin-cart.php"><i class="bi bi-receipt"></i> Quản lý vé</a>
          <a class="admin-nav-link" href="admin-user.php"><i class="bi bi-people"></i> Quản lý người dùng</a>
        </nav>

        <div class="admin-user d-flex align-items-center gap-2 mt-auto">
          <div>
            <p class="text-white fw-semibold mb-0">Admin User</p>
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
              <h1 class="h5 text-white mb-0">Quản lý vé</h1>
              <small class="text-muted">Theo dõi giao dịch và trạng thái vé</small>
            </div>
          </div>
        </header>

        <div class="admin-content">
          <div class="admin-card">
            <div class="table-responsive">
              <table class="table table-dark table-borderless align-middle mb-0">
                <thead class="text-muted small text-uppercase">
                  <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Sự kiện</th>
                    <th class="text-end">Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày</th>
                    <th class="text-center">Hành động</th>
                  </tr>
                </thead>
                <tbody class="text-white">
                  <?php foreach ($orders as $ord): [$cls,$label] = order_badge($ord['status']); ?>
                    <tr>
                      <td class="fw-semibold"><?= htmlspecialchars($ord['order_code']) ?></td>
                      <td>
                        <div class="d-flex flex-column">
                          <span class="fw-semibold"><?= htmlspecialchars($ord['customer_name'] ?? 'Khách lẻ') ?></span>
                          <small class="text-muted"><?= htmlspecialchars($ord['customer_email'] ?? '') ?></small>
                        </div>
                      </td>
                      <td><?= htmlspecialchars($ord['event_title'] ?? '—') ?></td>
                      <td class="text-end fw-semibold"><?= money_fmt((int)$ord['total_amount']) ?></td>
                      <td><span class="<?= $cls ?> d-inline-flex align-items-center gap-1"><span class="status-dot bg-white"></span><?= $label ?></span></td>
                      <td class="text-muted"><?= date('d/m/Y H:i', strtotime($ord['created_at'])) ?></td>
                      <td class="text-center">
                        <div class="btn-group btn-group-sm">
                          <button class="btn btn-outline-light" disabled><i class="bi bi-eye"></i></button>
                          <button class="btn btn-outline-light" disabled><i class="bi bi-pencil"></i></button>
                          <button class="btn btn-outline-danger" disabled><i class="bi bi-trash"></i></button>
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

