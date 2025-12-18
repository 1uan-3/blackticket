<?php
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_event_id'])) {
    $deleteId = (int)$_POST['delete_event_id'];
    if ($deleteId > 0) {
        $del = $pdo->prepare("DELETE FROM events WHERE id = :id");
        $del->execute(['id' => $deleteId]);
    }
    header('Location: admin-event.php?deleted=1');
    exit;
}

$events = $pdo->query("
  SELECT e.*,
    COALESCE(SUM(t.quantity),0) AS total_qty,
    COALESCE(SUM(t.sold),0) AS sold_qty
  FROM events e
  LEFT JOIN tickets t ON t.event_id = e.id
  GROUP BY e.id
  ORDER BY e.start_at DESC
")->fetchAll();

function event_badge(string $status): array {
    $map = [
        'onsale' => ['badge bg-success bg-opacity-25 text-success', 'Đang bán'],
        'upcoming' => ['badge bg-info bg-opacity-25 text-info', 'Sắp tới'],
        'ended' => ['badge bg-secondary bg-opacity-25 text-secondary', 'Đã kết thúc'],
        'draft' => ['badge bg-warning bg-opacity-25 text-warning', 'Bản nháp'],
    ];
    return $map[$status] ?? ['badge bg-secondary bg-opacity-25 text-secondary', ucfirst($status)];
}
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BuyTix Admin - Quản lý sự kiện</title>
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
          <a class="admin-nav-link active" href="admin-event.php"><i class="bi bi-calendar2-event"></i> Quản lý sự kiện</a>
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
          <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-light btn-sm d-md-none">
              <i class="bi bi-list"></i>
            </button>
            <div>
              <h1 class="h5 text-white mb-0">Quản lý sự kiện</h1>
              <small class="text-muted">Tổng số sự kiện: <?= count($events) ?></small>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="search-wrapper small">
              <div class="input-group">
                <span class="input-group-text bg-transparent border-0 text-white-50 ps-3"
                  ><i class="bi bi-search"></i
                ></span>
                <input type="text" class="form-control search-input border-0" placeholder="Tìm theo tên sự kiện, địa điểm..." />
              </div>
            </div>
            <a class="btn btn-accent btn-sm fw-bold d-flex align-items-center gap-2" href="insert-ticket.php">
              <i class="bi bi-plus-lg"></i> Tạo sự kiện mới
            </a>
          </div>
        </header>

        <div class="admin-content">
          <div class="admin-card">
            <div class="d-flex flex-wrap gap-2 mb-3">
              <button class="filter-chip active">Tất cả</button>
              <button class="filter-chip">Đang bán</button>
              <button class="filter-chip">Sắp tới</button>
              <button class="filter-chip">Đã kết thúc</button>
              <button class="filter-chip">Bản nháp</button>
            </div>

            <div class="table-responsive">
              <table class="table table-dark table-borderless align-middle mb-0">
                <thead class="text-muted small text-uppercase">
                  <tr>
                    <th>Tên sự kiện</th>
                    <th>Thời gian</th>
                    <th>Địa điểm</th>
                    <th>Giá vé</th>
                    <th class="text-center">Trạng thái</th>
                    <th>Tiến độ</th>
                    <th class="text-end">Thao tác</th>
                  </tr>
                </thead>
                <tbody class="text-white">
                  <?php foreach ($events as $ev): [$cls,$label] = event_badge($ev['status']); ?>
                    <?php
                      $total = max((int)$ev['total_qty'], 1);
                      $sold = (int)$ev['sold_qty'];
                      $percent = min(100, round($sold / $total * 100));
                      $priceLabel = '—';
                    ?>
                    <tr>
                      <td>
                        <div>
                          <p class="mb-0 fw-semibold"><?= htmlspecialchars($ev['title']) ?></p>
                          <small class="text-muted"><?= htmlspecialchars($ev['category'] ?? '') ?></small>
                        </div>
                      </td>
                      <td class="text-muted">
                        <?= $ev['start_at'] ? date('d/m/Y', strtotime($ev['start_at'])) : '' ?><br />
                        <small><?= $ev['start_at'] ? date('H:i', strtotime($ev['start_at'])) : '' ?></small>
                      </td>
                      <td class="text-muted"><?= htmlspecialchars($ev['location'] ?? '') ?></td>
                      <td class="fw-semibold"><?= $priceLabel ?></td>
                      <td class="text-center"><span class="<?= $cls ?>"><?= $label ?></span></td>
                      <td>
                        <div class="d-flex flex-column gap-1">
                          <div class="d-flex justify-content-between text-muted small">
                            <span><?= $percent ?>%</span><span><?= $sold ?>/<?= $total ?></span>
                          </div>
                          <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-accent" style="width: <?= $percent ?>%"></div>
                          </div>
                        </div>
                      </td>
                      <td class="text-end">
                        <div class="btn-group btn-group-sm">
                          <a class="btn btn-outline-light" href="event-detail.php?slug=<?= urlencode($ev['slug']) ?>"><i class="bi bi-eye"></i></a>
                          <a class="btn btn-outline-light" href="insert-ticket.php?id=<?= $ev['id'] ?>"><i class="bi bi-pencil"></i></a>
                          <form method="post" onsubmit="return confirm('Xóa sự kiện này?');" style="display:inline">
                            <input type="hidden" name="delete_event_id" value="<?= $ev['id'] ?>" />
                            <button class="btn btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button>
                          </form>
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
