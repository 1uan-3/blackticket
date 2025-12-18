<?php
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/auth.php';
require_admin();

$revenue = (int)$pdo->query("SELECT COALESCE(SUM(total_amount - discount + service_fee),0) FROM orders WHERE status='paid'")->fetchColumn();
$ticketsSold = (int)$pdo->query("SELECT COALESCE(SUM(oi.quantity),0) FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE o.status='paid'")->fetchColumn();
$activeEvents = (int)$pdo->query("SELECT COUNT(*) FROM events WHERE status IN ('onsale','upcoming')")->fetchColumn();
$newUsers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();

$upcoming = $pdo->query("SELECT id,title,location,start_at,status FROM events ORDER BY start_at LIMIT 5")->fetchAll();
$recentOrders = $pdo->query("SELECT o.order_code,o.status,o.created_at,u.name AS customer,e.title AS event_title FROM orders o LEFT JOIN users u ON u.id=o.user_id LEFT JOIN events e ON e.id=o.event_id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();

function status_badge(string $status): array {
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
    <title>BuyTix Admin - Dashboard</title>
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
          <a class="admin-nav-link active" href="admin.php"><i class="bi bi-speedometer2"></i> Tổng quan</a>
          <a class="admin-nav-link" href="admin-event.php"><i class="bi bi-calendar2-event"></i> Quản lý sự kiện</a>
          <a class="admin-nav-link" href="admin-cart.php"><i class="bi bi-receipt"></i> Quản lý vé</a>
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
          <div>
            <h1 class="h5 text-white mb-0">Tổng quan hệ thống</h1>
            <small class="text-muted">Dữ liệu bán vé 30 ngày qua</small>
          </div>
        </header>

        <div class="admin-content">
          <div class="row g-3 mb-3">
            <div class="col-12 col-sm-6 col-lg-3">
              <div class="admin-card">
                <p class="text-muted mb-1 small">Tổng doanh thu</p>
                <h4 class="text-white mb-1"><?= money_fmt($revenue) ?></h4>
                <small class="text-muted">Đã bao gồm phí dịch vụ</small>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
              <div class="admin-card">
                <p class="text-muted mb-1 small">Vé đã bán</p>
                <h4 class="text-white mb-1"><?= number_format($ticketsSold) ?></h4>
                <small class="text-muted">Tổng vé đã thanh toán</small>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
              <div class="admin-card">
                <p class="text-muted mb-1 small">Sự kiện đang chạy</p>
                <h4 class="text-white mb-1"><?= $activeEvents ?></h4>
                <small class="text-muted">Onsale / Sắp tới</small>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
              <div class="admin-card">
                <p class="text-muted mb-1 small">Người dùng mới (7 ngày)</p>
                <h4 class="text-white mb-1"><?= $newUsers ?></h4>
                <small class="text-muted">Đăng ký gần đây</small>
              </div>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-12 col-lg-8">
              <div class="admin-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div>
                    <p class="text-white fw-semibold mb-0">Sự kiện sắp tới</p>
                    <small class="text-muted">Top 5 sự kiện</small>
                  </div>
                  <a class="text-accent small" href="admin-event.php">Xem tất cả</a>
                </div>
                <div class="table-responsive">
                  <table class="table table-dark table-borderless align-middle mb-0">
                    <thead class="text-muted small text-uppercase">
                      <tr>
                        <th>Tên sự kiện</th>
                        <th>Ngày</th>
                        <th>Trạng thái</th>
                      </tr>
                    </thead>
                    <tbody class="text-white">
                      <?php foreach ($upcoming as $ev): ?>
                        <tr>
                          <td><?= htmlspecialchars($ev['title']) ?></td>
                          <td class="text-muted"><?= $ev['start_at'] ? date('d/m/Y H:i', strtotime($ev['start_at'])) : '' ?></td>
                          <td>
                            <span class="badge bg-info bg-opacity-25 text-info"><?= htmlspecialchars($ev['status']) ?></span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="col-12 col-lg-4">
              <div class="admin-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <p class="text-white fw-semibold mb-0">Hoạt động gần đây</p>
                </div>
                <div class="d-flex flex-column gap-3">
                  <?php foreach ($recentOrders as $ord): [$cls,$label] = status_badge($ord['status']); ?>
                    <div class="d-flex gap-2">
                      <div class="timeline-dot bg-accent-subtle text-accent">
                        <i class="bi bi-receipt"></i>
                      </div>
                      <div>
                        <p class="text-white mb-1 small">
                          <strong><?= htmlspecialchars($ord['customer'] ?? 'Khách lẻ') ?></strong>
                          - <?= htmlspecialchars($ord['event_title'] ?? 'Sự kiện') ?>
                        </p>
                        <p class="text-muted small mb-1"><?= htmlspecialchars($ord['order_code']) ?> • <?= date('d/m/Y H:i', strtotime($ord['created_at'])) ?></p>
                        <span class="<?= $cls ?>"><?= $label ?></span>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>

