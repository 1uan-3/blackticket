<?php
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/auth.php';
require_admin();

$error = '';
$success = false;
$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$event = null;
$tickets = [];

if ($eventId) {
    $eventStmt = $pdo->prepare("SELECT * FROM events WHERE id = :id");
    $eventStmt->execute(['id' => $eventId]);
    $event = $eventStmt->fetch();
    if ($event) {
        $ticketStmt = $pdo->prepare("SELECT * FROM tickets WHERE event_id = :id ORDER BY display_order, id");
        $ticketStmt->execute(['id' => $eventId]);
        $tickets = $ticketStmt->fetchAll();
    } else {
        $error = 'Không tìm thấy sự kiện cần chỉnh sửa';
    }
}

if (!$tickets) {
    $tickets = [
        ['name' => 'VIP Zone A', 'price' => 2500000, 'quantity' => 100],
        ['name' => 'Standard', 'price' => 800000, 'quantity' => 500],
    ];
}

function unique_slug_for_event(PDO $pdo, string $title, int $excludeId = 0): string {
    $slug = slugify($title);
    $base = $slug;
    $i = 1;
    while (true) {
        $sql = "SELECT id FROM events WHERE slug = :slug";
        if ($excludeId) $sql .= " AND id != :exclude";
        $stmt = $pdo->prepare($sql);
        $params = ['slug' => $slug];
        if ($excludeId) $params['exclude'] = $excludeId;
        $stmt->execute($params);
        if (!$stmt->fetch()) break;
        $slug = $base . '-' . $i;
        $i++;
    }
    return $slug;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $organizer = trim($_POST['organizer'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $start_at = $_POST['start_at'] ?? null;
    $end_at = $_POST['end_at'] ?? null;
    $location = trim($_POST['location'] ?? '');
    $poster_url = trim($_POST['poster_url'] ?? '');
    $map_url = trim($_POST['seating_map_url'] ?? '');
    $status = $_POST['status'] ?? 'draft';
    $editId = (int)($_POST['event_id'] ?? 0);

    $ticket_names = $_POST['ticket_name'] ?? [];
    $ticket_prices = $_POST['ticket_price'] ?? [];
    $ticket_qtys = $_POST['ticket_qty'] ?? [];

    if (!$title) {
        $error = 'Vui lòng nhập tên sự kiện';
    } elseif (empty($ticket_names)) {
        $error = 'Vui lòng thêm ít nhất một loại vé';
    } else {
        try {
            $pdo->beginTransaction();

            if ($editId) {
                $exists = $pdo->prepare("SELECT id FROM events WHERE id = :id");
                $exists->execute(['id' => $editId]);
                if (!$exists->fetch()) {
                    throw new Exception('Sự kiện không tồn tại');
                }
            }

            $slug = unique_slug_for_event($pdo, $title, $editId);

            if ($editId) {
                $stmt = $pdo->prepare("UPDATE events SET title=:title, slug=:slug, category=:category, organizer=:organizer, description=:description, start_at=:start_at, end_at=:end_at, location=:location, poster_url=:poster_url, seating_map_url=:map_url, status=:status WHERE id = :id");
                $stmt->execute([
                    'title' => $title,
                    'slug' => $slug,
                    'category' => $category,
                    'organizer' => $organizer,
                    'description' => $description,
                    'start_at' => $start_at ?: null,
                    'end_at' => $end_at ?: null,
                    'location' => $location,
                    'poster_url' => $poster_url,
                    'map_url' => $map_url,
                    'status' => $status,
                    'id' => $editId,
                ]);
                $pdo->prepare("DELETE FROM tickets WHERE event_id = :id")->execute(['id' => $editId]);
                $eventId = $editId;
            } else {
                $stmt = $pdo->prepare("INSERT INTO events (title, slug, category, organizer, description, start_at, end_at, location, poster_url, seating_map_url, status) VALUES (:title, :slug, :category, :organizer, :description, :start_at, :end_at, :location, :poster_url, :map_url, :status)");
                $stmt->execute([
                    'title' => $title,
                    'slug' => $slug,
                    'category' => $category,
                    'organizer' => $organizer,
                    'description' => $description,
                    'start_at' => $start_at ?: null,
                    'end_at' => $end_at ?: null,
                    'location' => $location,
                    'poster_url' => $poster_url,
                    'map_url' => $map_url,
                    'status' => $status,
                ]);
                $eventId = $pdo->lastInsertId();
            }

            $ticketStmt = $pdo->prepare("INSERT INTO tickets (event_id, name, price, quantity, sold, status, display_order) VALUES (:event_id, :name, :price, :qty, 0, 'available', :ord)");
            foreach ($ticket_names as $idx => $name) {
                $name = trim($name);
                if (!$name) continue;
                $price = (int)($ticket_prices[$idx] ?? 0);
                $qty = max(0, (int)($ticket_qtys[$idx] ?? 0));
                $ticketStmt->execute([
                    'event_id' => $eventId,
                    'name' => $name,
                    'price' => $price,
                    'qty' => $qty,
                    'ord' => $idx,
                ]);
            }

            $pdo->commit();
            $success = true;
            $redirectTarget = $editId ? 'admin-event.php?updated=1' : 'admin-event.php?created=1';
            header("Location: " . $redirectTarget);
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Lưu sự kiện thất bại: ' . $e->getMessage();
        }
    }
}

$page_title = $eventId ? 'Chỉnh sửa sự kiện - BuyTix' : 'Tạo sự kiện mới - BuyTix';
$titleText = $eventId ? 'Chỉnh sửa sự kiện' : 'Thêm sự kiện';
$startVal = $event && $event['start_at'] ? date('Y-m-d\TH:i', strtotime($event['start_at'])) : '';
$endVal = $event && $event['end_at'] ? date('Y-m-d\TH:i', strtotime($event['end_at'])) : '';
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($page_title) ?></title>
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
              <h1 class="h5 text-white mb-0"><?= htmlspecialchars($titleText) ?></h1>
              <small class="text-muted"><?= $eventId ? 'Cập nhật thông tin sự kiện và loại vé' : 'Tạo sự kiện mới cùng các loại vé' ?></small>
            </div>
          </div>
        </header>

        <div class="admin-content">
          <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
          <form method="post" class="row g-4">
            <input type="hidden" name="event_id" value="<?= $eventId ?>" />
            <div class="col-12 col-lg-8 d-flex flex-column gap-3">
              <div class="admin-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <h6 class="text-white fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-calendar3 text-accent"></i> Thông tin sự kiện
                  </h6>
                  <a class="btn btn-outline-light btn-sm" href="admin-event.php"><i class="bi bi-arrow-left"></i> Quay lại</a>
                </div>
                <div class="row g-3">
                  <div class="col-12 col-md-8">
                    <label class="form-label text-muted small">Tên sự kiện</label>
                    <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($event['title'] ?? '') ?>" required />
                  </div>
                  <div class="col-12 col-md-4">
                    <label class="form-label text-muted small">Đơn vị tổ chức</label>
                    <input type="text" class="form-control" name="organizer" value="<?= htmlspecialchars($event['organizer'] ?? '') ?>" />
                  </div>
                  <div class="col-12 col-md-6">
                    <label class="form-label text-muted small">Danh mục</label>
                    <input type="text" class="form-control" name="category" value="<?= htmlspecialchars($event['category'] ?? '') ?>" />
                  </div>
                  <div class="col-12 col-md-6">
                    <label class="form-label text-muted small">Địa điểm</label>
                    <input type="text" class="form-control" name="location" value="<?= htmlspecialchars($event['location'] ?? '') ?>" />
                  </div>
                  <div class="col-12">
                    <label class="form-label text-muted small">Mô tả</label>
                    <textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($event['description'] ?? '') ?></textarea>
                  </div>
                  <div class="col-12 col-md-6">
                    <label class="form-label text-muted small">Thời gian bắt đầu</label>
                    <input type="datetime-local" class="form-control" name="start_at" value="<?= $startVal ?>" />
                  </div>
                  <div class="col-12 col-md-6">
                    <label class="form-label text-muted small">Thời gian kết thúc</label>
                    <input type="datetime-local" class="form-control" name="end_at" value="<?= $endVal ?>" />
                  </div>
                  <div class="col-12">
                    <label class="form-label text-muted small">Poster URL</label>
                    <input type="text" class="form-control" name="poster_url" value="<?= htmlspecialchars($event['poster_url'] ?? '') ?>" />
                  </div>
                  <div class="col-12">
                    <label class="form-label text-muted small">Sơ đồ chỗ ngồi URL</label>
                    <input type="text" class="form-control" name="seating_map_url" value="<?= htmlspecialchars($event['seating_map_url'] ?? '') ?>" />
                  </div>
                  <div class="col-12">
                    <label class="form-label text-muted small">Trạng thái</label>
                    <select name="status" class="form-select">
                      <?php
                        $statuses = ['draft' => 'Bản nháp', 'upcoming' => 'Sắp tới', 'onsale' => 'Đang bán', 'ended' => 'Đã kết thúc'];
                        $currentStatus = $event['status'] ?? 'draft';
                        foreach ($statuses as $value => $label) {
                            $sel = $currentStatus === $value ? 'selected' : '';
                            echo "<option value=\"{$value}\" {$sel}>{$label}</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
              </div>

              <div class="admin-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <h6 class="text-white fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-ticket-perforated text-accent"></i> Cấu hình vé
                  </h6>
                  <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button class="btn btn-outline-light btn-sm" type="button" id="addTicketRow">
                      <i class="bi bi-plus-lg"></i> Thêm loại vé
                    </button>
                    <button class="btn btn-outline-light btn-sm" type="button" id="addTicketRowBulk" title="Thêm nhanh 3 loại vé mới">
                      <i class="bi bi-plus-lg"></i> Thêm 3 loại vé
                    </button>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table table-dark table-borderless align-middle mb-0">
                    <thead class="text-muted small text-uppercase">
                      <tr>
                        <th>Loại vé</th>
                        <th>Giá (VND)</th>
                        <th>Số lượng</th>
                        <th class="text-end">Hành động</th>
                      </tr>
                    </thead>
                    <tbody class="text-white" id="ticketRows">
                      <?php foreach ($tickets as $idx => $tk): ?>
                        <tr>
                          <td><input class="form-control" type="text" name="ticket_name[]" value="<?= htmlspecialchars($tk['name']) ?>" /></td>
                          <td><input class="form-control" type="number" name="ticket_price[]" value="<?= htmlspecialchars((int)$tk['price']) ?>" /></td>
                          <td><input class="form-control" type="number" name="ticket_qty[]" value="<?= htmlspecialchars((int)$tk['quantity']) ?>" /></td>
                          <td class="text-end">
                            <button class="btn btn-outline-danger btn-sm btn-remove-row" type="button"><i class="bi bi-trash"></i></button>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <div class="col-12 col-lg-4 d-flex flex-column gap-3">
              <div class="admin-card">
                <h6 class="text-white fw-bold mb-3 d-flex align-items-center gap-2">
                  <i class="bi bi-sliders text-accent"></i> Thiết lập
                </h6>
                <p class="text-muted small mb-1">Kiểm tra thông tin trước khi lưu sự kiện.</p>
              </div>
              <div class="d-grid gap-2">
                <button class="btn btn-accent fw-bold" type="submit"><?= $eventId ? 'Cập nhật sự kiện' : 'Lưu sự kiện' ?></button>
                <a class="btn btn-outline-light" href="admin-event.php">Hủy bỏ</a>
              </div>
            </div>
          </form>
        </div>
      </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script>
      document.addEventListener("DOMContentLoaded", () => {
        const rows = document.getElementById("ticketRows");
        const addBtn = document.getElementById("addTicketRow");
        const addBulkBtn = document.getElementById("addTicketRowBulk");

        if (!rows || !addBtn) return;

        const createRow = () => {
          const tr = document.createElement("tr");
          tr.innerHTML = `
            <td><input class="form-control" type="text" name="ticket_name[]" placeholder="Tên loại vé" required /></td>
            <td><input class="form-control" type="number" name="ticket_price[]" min="0" step="1000" placeholder="Giá vé" /></td>
            <td><input class="form-control" type="number" name="ticket_qty[]" min="0" step="1" placeholder="Số lượng" /></td>
            <td class="text-end">
              <button class="btn btn-outline-danger btn-sm btn-remove-row" type="button" aria-label="Xóa loại vé">
                <i class="bi bi-trash"></i>
              </button>
            </td>
          `;
          return tr;
        };

        const addRows = (count = 1) => {
          for (let i = 0; i < count; i++) {
            rows.appendChild(createRow());
          }
          updateRemoveState();
        };

        const updateRemoveState = () => {
          const buttons = rows.querySelectorAll(".btn-remove-row");
          const shouldDisable = buttons.length <= 1;
          buttons.forEach((btn) => (btn.disabled = shouldDisable));
        };

        addBtn.addEventListener("click", () => addRows(1));
        if (addBulkBtn) {
          addBulkBtn.addEventListener("click", () => addRows(3));
        }

        rows.addEventListener("click", (event) => {
          const btn = event.target.closest(".btn-remove-row");
          if (!btn) return;
          if (rows.querySelectorAll("tr").length <= 1) return;
          btn.closest("tr")?.remove();
          updateRemoveState();
        });

        updateRemoveState();
      });
    </script>
  </body>
</html>
