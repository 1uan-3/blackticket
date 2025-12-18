<?php
$page_title = 'Vé của tôi - BuyTix';
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/auth.php';
require_login();
$user = current_user();

$ordersStmt = $pdo->prepare("
  SELECT o.*, e.title AS event_title, e.location, e.start_at, e.poster_url
  FROM orders o
  LEFT JOIN events e ON e.id = o.event_id
  WHERE o.user_id = :uid
  ORDER BY o.created_at DESC
");
$ordersStmt->execute(['uid' => $user['id']]);
$orders = $ordersStmt->fetchAll();

$orderItems = [];
if ($orders) {
    $ids = array_column($orders, 'id');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $itemsStmt = $pdo->prepare("
      SELECT oi.*, t.name
      FROM order_items oi
      JOIN tickets t ON t.id = oi.ticket_id
      WHERE oi.order_id IN ($placeholders)
    ");
    $itemsStmt->execute($ids);
    foreach ($itemsStmt->fetchAll() as $row) {
        $orderItems[$row['order_id']][] = $row;
    }
}

function order_status_view(string $status): array
{
    switch ($status) {
        case 'paid':
            return ['success', 'Đã mua', 'Đã thanh toán'];
        case 'cancelled':
            return ['cancelled', 'Đã hủy', 'Đơn đã bị hủy'];
        case 'refunded':
            return ['cancelled', 'Đã hoàn tiền', 'Đã hoàn tiền'];
        default:
            return ['pending', 'Đang chờ xử lý', 'Chờ thanh toán'];
    }
}

function order_quantity(array $items): int
{
    $total = 0;
    foreach ($items as $item) {
        $total += (int)$item['quantity'];
    }
    return $total;
}

$summary = [
    'totalOrders' => count($orders),
    'tickets' => 0,
    'paid' => 0,
    'pending' => 0,
    'cancelled' => 0,
    'paidAmount' => 0,
];

foreach ($orders as $ord) {
    $qty = order_quantity($orderItems[$ord['id']] ?? []);
    $summary['tickets'] += $qty;
    switch ($ord['status']) {
        case 'paid':
            $summary['paid'] += 1;
            $summary['paidAmount'] += (int)$ord['total_amount'];
            break;
        case 'pending':
            $summary['pending'] += 1;
            break;
        default:
            $summary['cancelled'] += 1;
    }
}

include __DIR__ . '/includes/header.php';
?>
<main class="container main-content py-4 cart-page">
  <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4">
    <div>
      <p class="text-muted small mb-2">Vé bạn đã mua và các đơn đang chờ thanh toán</p>
      <h1 class="h3 fw-bold mb-0">Vé của tôi</h1>
    </div>
    <a class="btn btn-outline-light btn-sm d-flex align-items-center gap-2" href="index.php">
      <i class="bi bi-arrow-left"></i>
      Tiếp tục khám phá
    </a>
  </div>

  <div class="cart-toolbar p-3 rounded-3 mb-3">
    <div class="row g-3 align-items-center">
      <div class="col-12 col-lg-6">
        <div class="input-group cart-search">
          <span class="input-group-text bg-transparent border-0 text-muted ps-2">
            <i class="bi bi-search"></i>
          </span>
          <input
            id="ticketSearch"
            type="search"
            class="form-control border-0 shadow-none"
            placeholder="Tìm kiếm theo tên sự kiện"
            aria-label="Tìm kiếm vé"
          />
        </div>
      </div>
      <div class="col-12 col-lg-6">
        <div class="d-flex flex-wrap gap-2 justify-content-lg-end cart-filters">
          <button class="btn btn-filter active" type="button" data-filter-status="all">Tất cả các vé</button>
          <button class="btn btn-filter" type="button" data-filter-status="success">Đã mua thành công</button>
          <button class="btn btn-filter" type="button" data-filter-status="pending">Đang chờ xử lý</button>
          <button class="btn btn-filter" type="button" data-filter-status="cancelled">Đã hủy</button>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-12 col-lg-8 d-flex flex-column gap-3">
      <?php foreach ($orders as $ord): ?>
        <?php
          $items = $orderItems[$ord['id']] ?? [];
          [$filterStatus, $statusLabel, $statusNote] = order_status_view($ord['status']);
          $qty = order_quantity($items);
          $title = $ord['event_title'] ?: ('Đơn hàng ' . $ord['order_code']);
          $startTime = $ord['start_at'] ? date('H:i d/m/Y', strtotime($ord['start_at'])) : 'Thời gian cập nhật sau';
          $location = $ord['location'] ?: 'Địa điểm đang cập nhật';
        ?>
        <div
          class="ticket-card d-flex flex-column flex-lg-row gap-3"
          data-status="<?= $filterStatus ?>"
          data-title="<?= htmlspecialchars($title) ?>"
        >
          <div
            class="ticket-thumb"
            style="background-image: url('<?= htmlspecialchars($ord['poster_url'] ?? '') ?>');"
            aria-label="<?= htmlspecialchars($title) ?>"
          ></div>
          <div class="flex-grow-1 d-flex flex-column gap-2">
            <div class="d-flex align-items-start justify-content-between gap-2 flex-wrap">
              <div>
                <p class="mb-1 text-white fw-semibold"><?= htmlspecialchars($title) ?></p>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <span class="badge status-badge <?= $filterStatus ?>"><?= $statusLabel ?></span>
                  <span class="text-muted small">Số lượng: <?= $qty ?></span>
                </div>
              </div>
              <span class="text-muted small d-flex align-items-center gap-1">
                <i class="bi bi-clock"></i>
                <?= date('d/m/Y H:i', strtotime($ord['created_at'])) ?>
              </span>
            </div>
            <p class="ticket-meta mb-0">
              <i class="bi bi-calendar-event"></i>
              <?= htmlspecialchars($startTime) ?>
            </p>
            <p class="ticket-meta mb-0">
              <i class="bi bi-geo-alt"></i>
              <?= htmlspecialchars($location) ?>
            </p>
            <div class="ticket-actions d-flex flex-wrap align-items-center gap-2 mt-auto">
              <a class="btn btn-outline-light btn-sm" href="payment-successful.php?code=<?= urlencode($ord['order_code']) ?>">
                <i class="bi bi-eye"></i> Xem chi tiết
              </a>
              <?php if ($ord['status'] === 'pending'): ?>
                <a class="btn btn-accent btn-sm" href="payment.php?code=<?= urlencode($ord['order_code']) ?>">
                  <i class="bi bi-credit-card"></i> Thanh toán ngay
                </a>
              <?php elseif ($ord['status'] === 'paid'): ?>
                <span class="badge bg-accent-subtle text-white fw-semibold">Tổng: <?= money_fmt((int)$ord['total_amount']) ?></span>
              <?php else: ?>
                <span class="badge status-badge cancelled"><?= $statusNote ?></span>
              <?php endif; ?>
              <span class="text-muted small ms-auto">Mã đơn: <?= htmlspecialchars($ord['order_code']) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

      <div class="ticket-card ticket-empty-state text-center py-4 <?= $orders ? 'd-none' : '' ?>">
        <div class="mb-2">
          <span class="badge status-badge pending">Không có vé</span>
        </div>
        <p class="text-muted mb-1">Hiện chưa có vé phù hợp để hiển thị.</p>
        <a class="btn btn-accent btn-sm" href="index.php"><i class="bi bi-plus-lg"></i> Khám phá sự kiện</a>
      </div>
    </div>

    <div class="col-12 col-lg-4">
      <div class="cart-summary">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div>
            <p class="text-white fw-semibold mb-0">Tổng quan vé</p>
            <small class="text-muted"><?= $summary['totalOrders'] ?> đơn · <?= $summary['tickets'] ?> vé</small>
          </div>
          <span class="badge bg-accent-subtle text-white fw-semibold">Cập nhật</span>
        </div>

        <div class="summary-card">
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Đã thanh toán</span>
            <span class="text-white fw-semibold"><?= $summary['paid'] ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Đang chờ thanh toán</span>
            <span class="text-white fw-semibold"><?= $summary['pending'] ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Đã hủy/hoàn</span>
            <span class="text-white fw-semibold"><?= $summary['cancelled'] ?></span>
          </div>
          <div class="d-flex justify-content-between align-items-center pt-2 border-top border-white-10">
            <span class="text-white fw-bold">Tổng đã chi</span>
            <span class="text-white fw-bold fs-5"><?= money_fmt($summary['paidAmount']) ?></span>
          </div>
        </div>

        <div class="mt-3 d-flex align-items-center gap-2 text-muted small">
          <i class="bi bi-shield-check text-success"></i>
          Vé đã được lưu trong tài khoản của bạn.
        </div>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
