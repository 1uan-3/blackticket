<?php
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';

$eventId = (int)($_GET['event'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = :id");
$stmt->execute(['id' => $eventId]);
$event = $stmt->fetch();
if (!$event) {
    http_response_code(404);
    echo "Không tìm thấy sự kiện";
    exit;
}

$ticketsStmt = $pdo->prepare("SELECT * FROM tickets WHERE event_id = :id AND status != 'hidden' ORDER BY display_order");
$ticketsStmt->execute(['id' => $event['id']]);
$tickets = $ticketsStmt->fetchAll();

$page_title = 'Chọn vé - ' . $event['title'];
include __DIR__ . '/includes/header.php';
?>
<main class="container main-content py-4 choose-ticket">
  <div class="event-breadcrumb mb-3">
    <a href="index.php">Trang chủ</a>
    <span>/</span>
    <a href="event-detail.php?slug=<?= urlencode($event['slug']) ?>">Sự kiện</a>
    <span>/</span>
    <span>Chọn vé</span>
  </div>

  <div class="row g-4">
    <div class="col-12 col-lg-8 d-flex flex-column gap-3">
      <div class="event-card-panel ticket-event-card d-flex flex-column flex-md-row gap-3">
        <div
          class="ticket-event-thumb"
          style="background-image: url('<?= htmlspecialchars($event['poster_url'] ?: '') ?>');"
        ></div>
        <div class="d-flex flex-column gap-2 flex-grow-1">
          <h1 class="h4 fw-bold text-white mb-1"><?= htmlspecialchars($event['title']) ?></h1>
          <div class="d-flex align-items-center gap-2 text-muted small">
            <i class="bi bi-calendar-event"></i>
            <span><?= $event['start_at'] ? date('H:i - d/m/Y', strtotime($event['start_at'])) : '' ?></span>
          </div>
          <div class="d-flex align-items-center gap-2 text-muted small">
            <i class="bi bi-geo-alt"></i>
            <span><?= htmlspecialchars($event['location'] ?? '') ?></span>
          </div>
        </div>
      </div>

      <?php foreach ($tickets as $ticket): ?>
        <?php
          $status = $ticket['status'];
          $disabled = $status === 'soldout';
          $badge = [
            'available' => 'badge-available',
            'soldout' => 'badge-soldout',
            'hidden' => 'badge-soldout',
          ][$status] ?? 'badge-available';
          $badgeText = [
            'available' => 'Còn vé',
            'soldout' => 'Hết vé',
            'hidden' => 'Ẩn',
          ][$status] ?? 'Còn vé';
        ?>
        <div class="ticket-option <?= $status === 'soldout' ? 'sold-out' : '' ?>" data-price="<?= $ticket['price'] ?>" data-id="<?= $ticket['id'] ?>" data-title="<?= htmlspecialchars($ticket['name']) ?>">
          <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
            <div class="flex-grow-1">
              <div class="d-flex align-items-center gap-2 mb-1">
                <h6 class="mb-0 text-white fw-bold"><?= htmlspecialchars($ticket['name']) ?></h6>
                <span class="ticket-badge <?= $badge ?>"><?= $badgeText ?></span>
              </div>
              <p class="text-accent fw-bold fs-5 mb-0"><?= money_fmt((int)$ticket['price']) ?></p>
            </div>
            <div class="quantity-control">
              <button class="btn-qty" type="button" data-action="minus" <?= $disabled ? 'disabled' : '' ?>>
                <i class="bi bi-dash"></i>
              </button>
              <span class="qty-value">0</span>
              <button class="btn-qty" type="button" data-action="plus" <?= $disabled ? 'disabled' : '' ?>>
                <i class="bi bi-plus"></i>
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="col-12 col-lg-4">
      <div class="choose-summary p-4 rounded-3 position-sticky" style="top: 110px">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h5 class="mb-0 text-white fw-bold">Thông tin đặt vé</h5>
          <span class="badge bg-light text-dark">Bước 1/3</span>
        </div>

        <form method="post" action="payment.php">
          <div class="summary-list d-flex flex-column gap-2 mb-3" data-summary-list>
            <p class="text-muted small mb-0">Chưa chọn vé nào.</p>
          </div>

          <div class="border-top border-white-10 pt-3">
            <div class="d-flex justify-content-between text-muted mb-1">
              <span>Tạm tính</span>
              <span id="summarySubtotal">0đ</span>
            </div>
            <div class="d-flex justify-content-between text-muted mb-2">
              <span>Phí dịch vụ (5%)</span>
              <span id="summaryFee">0đ</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top border-white-10">
              <span class="text-white fw-bold">Tổng cộng</span>
              <span class="text-white fw-bold fs-5" id="summaryTotal">0đ</span>
            </div>
          </div>

          <input type="hidden" name="event_id" value="<?= $event['id'] ?>" />
          <input type="hidden" name="selections" id="ticketSelections" value="" />

          <div class="d-grid gap-2 mt-3">
            <button class="btn btn-accent fw-bold py-2" type="submit">Tiếp tục thanh toán</button>
            <button class="btn btn-outline-light py-2" type="button">Lưu chọn vé</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>

