<?php
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/auth.php';

$code = $_GET['code'] ?? '';
$stmt = $pdo->prepare("SELECT o.*, e.title AS event_title, e.location, e.start_at, e.poster_url FROM orders o JOIN events e ON e.id = o.event_id WHERE o.order_code = :code");
$stmt->execute(['code' => $code]);
$order = $stmt->fetch();
if (!$order) {
    http_response_code(404);
    echo "Không tìm thấy đơn hàng";
    exit;
}
$itemsStmt = $pdo->prepare("SELECT oi.*, t.name FROM order_items oi JOIN tickets t ON t.id = oi.ticket_id WHERE oi.order_id = :id");
$itemsStmt->execute(['id' => $order['id']]);
$items = $itemsStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Thanh toán thành công - BuyTix</title>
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
  <body class="app-body">
    <div class="layout">
      <main class="container main-content py-4 payment-success">
        <div class="event-breadcrumb mb-3">
          <a href="index.php">Trang chủ</a>
          <span>/</span>
          <span>Thanh toán</span>
          <span>/</span>
          <span>Thành công</span>
        </div>

        <div class="success-hero text-center mb-4">
          <div class="success-icon mx-auto mb-3">
            <i class="bi bi-check2"></i>
          </div>
          <h1 class="h3 fw-bold text-white mb-2">Thanh toán thành công!</h1>
          <p class="text-muted mb-1">
            Mã đơn hàng: <span class="text-accent fw-bold"><?= htmlspecialchars($order['order_code']) ?></span>
          </p>
          <p class="text-muted mb-0">
            Vé điện tử đã được gửi tới email của bạn.
          </p>
        </div>

        <div class="row g-4">
          <div class="col-12 col-lg-8 d-flex flex-column gap-3">
            <div class="event-card-panel d-flex flex-column flex-md-row gap-3 ticket-receipt">
              <div
                class="ticket-event-thumb"
                style="background-image: url('<?= htmlspecialchars($order['poster_url'] ?? '') ?>');"
              ></div>
              <div class="d-flex flex-column gap-2 flex-grow-1">
                <div class="d-flex flex-wrap align-items-center gap-2">
                  <span class="badge bg-success bg-opacity-25 text-success fw-semibold"
                    ><i class="bi bi-check-circle"></i> Thành công</span
                  >
                  <span class="badge bg-accent-subtle text-white fw-semibold">Sắp diễn ra</span>
                </div>
                <h4 class="text-white mb-1"><?= htmlspecialchars($order['event_title']) ?></h4>
                <p class="text-muted small mb-1">
                  <i class="bi bi-calendar-event text-accent"></i>
                  <?= $order['start_at'] ? date('H:i - d/m/Y', strtotime($order['start_at'])) : '' ?>
                </p>
                <p class="text-muted small mb-1">
                  <i class="bi bi-geo-alt text-accent"></i>
                  <?= htmlspecialchars($order['location'] ?? '') ?>
                </p>
              </div>
            </div>

            <div class="event-card-panel">
              <h6 class="text-white fw-bold mb-3">Chi tiết thanh toán</h6>
              <div class="table-responsive">
                <table class="table table-dark table-borderless align-middle mb-0">
                  <thead class="bg-transparent text-muted small text-uppercase">
                    <tr>
                      <th>Loại vé</th>
                      <th class="text-center">SL</th>
                      <th class="text-end">Thành tiền</th>
                    </tr>
                  </thead>
                  <tbody class="text-white">
                    <?php $subtotal = 0; foreach ($items as $it): $subtotal += $it['unit_price']*$it['quantity']; ?>
                      <tr>
                        <td><?= htmlspecialchars($it['name']) ?></td>
                        <td class="text-center text-muted"><?= $it['quantity'] ?></td>
                        <td class="text-end fw-semibold"><?= money_fmt($it['unit_price']*$it['quantity']) ?></td>
                      </tr>
                    <?php endforeach; ?>
                    <tr class="border-top border-white-10">
                      <td colspan="2" class="text-muted text-end">Tổng cộng</td>
                      <td class="text-end text-accent fw-bold fs-5"><?= money_fmt((int)$order['total_amount']) ?></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="col-12 col-lg-4 d-flex flex-column gap-3">
            <div class="payment-summary p-4 rounded-3">
              <h6 class="text-white fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-receipt"></i> Thông tin đơn hàng
              </h6>
              <div class="summary-item py-2 border-bottom border-white-10">
                <span class="text-muted small">Mã đơn hàng</span>
                <span class="text-white fw-semibold"><?= htmlspecialchars($order['order_code']) ?></span>
              </div>
              <div class="summary-item py-2 border-bottom border-white-10">
                <span class="text-muted small">Ngày giao dịch</span>
                <span class="text-white fw-semibold"><?= date('d/m/Y', strtotime($order['created_at'])) ?></span>
              </div>
              <div class="summary-item py-2 border-bottom border-white-10">
                <span class="text-muted small">Trạng thái</span>
                <span class="badge bg-success bg-opacity-25 text-success fw-semibold">Thành công</span>
              </div>
              <div class="summary-item py-2">
                <span class="text-muted small">Tổng cộng</span>
                <span class="text-accent fw-bold fs-5"><?= money_fmt((int)$order['total_amount']) ?></span>
              </div>
            </div>

            <div class="event-card-panel d-flex align-items-start gap-2">
              <i class="bi bi-envelope-check text-accent fs-4"></i>
              <div>
                <h6 class="text-white fw-bold mb-1">Nhận vé điện tử</h6>
                <p class="text-muted small mb-0">
                  Vé đã được gửi tới email của bạn. Vui lòng kiểm tra cả mục Spam nếu chưa thấy.
                </p>
              </div>
            </div>

            <div class="d-grid gap-2">
              <a class="btn btn-accent fw-bold" href="#"><i class="bi bi-download"></i> Tải vé điện tử (PDF)</a>
              <a class="btn btn-outline-light" href="index.php"><i class="bi bi-house"></i> Về trang chủ</a>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

