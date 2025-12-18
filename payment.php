<?php
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/auth.php';

require_login();
$user = current_user();

function get_order(PDO $pdo, string $code, ?int $userId = null): ?array {
    $stmt = $pdo->prepare("SELECT o.*, e.title AS event_title, e.location, e.start_at, e.slug FROM orders o JOIN events e ON e.id = o.event_id WHERE o.order_code = :code");
    $stmt->execute(['code' => $code]);
    $order = $stmt->fetch();
    if (!$order) return null;

    if ($userId !== null) {
        if ($order['user_id'] && (int)$order['user_id'] !== $userId) {
            return null;
        }
        if (!$order['user_id']) {
            $assign = $pdo->prepare("UPDATE orders SET user_id = :uid WHERE id = :id");
            $assign->execute(['uid' => $userId, 'id' => $order['id']]);
            $order['user_id'] = $userId;
        }
    }

    $itemsStmt = $pdo->prepare("SELECT oi.*, t.name FROM order_items oi JOIN tickets t ON t.id = oi.ticket_id WHERE oi.order_id = :id");
    $itemsStmt->execute(['id' => $order['id']]);
    $order['items'] = $itemsStmt->fetchAll();
    return $order;
}

$order = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['pay_code'])) {
        $code = $_POST['pay_code'];
        $order = get_order($pdo, $code, $user['id'] ?? null);
        if ($order && $order['status'] === 'pending') {
            $upd = $pdo->prepare("UPDATE orders SET status='paid' WHERE id = :id");
            $upd->execute(['id' => $order['id']]);
            header("Location: payment-successful.php?code=" . urlencode($code));
            exit;
        } else {
            $error = 'Đơn hàng không hợp lệ';
        }
    } elseif (isset($_POST['discount_code'], $_POST['order_code'])) {
        $code = $_POST['order_code'];
        $order = get_order($pdo, $code, $user['id'] ?? null);
        if ($order && $order['status'] === 'pending') {
            $discountCode = trim($_POST['discount_code']);
            $subtotal = 0;
            foreach ($order['items'] as $it) {
                $subtotal += $it['unit_price'] * $it['quantity'];
            }
            $newDiscount = 0;
            if (strcasecmp($discountCode, 'BuyTixNEW') === 0) {
                $newDiscount = 100000;
            } elseif ($discountCode !== '') {
                $error = 'Mã giảm giá không hợp lệ';
            }
            if ($newDiscount > 0) {
                $newTotal = max(0, $subtotal + (int)$order['service_fee'] - $newDiscount);
                $upd = $pdo->prepare("UPDATE orders SET discount = :discount, total_amount = :total WHERE id = :id");
                $upd->execute([
                    'discount' => $newDiscount,
                    'total' => $newTotal,
                    'id' => $order['id'],
                ]);
                $order['discount'] = $newDiscount;
                $order['total_amount'] = $newTotal;
            }
        } else {
            $error = 'Không tìm thấy đơn hàng';
        }
    } elseif (isset($_POST['event_id'], $_POST['selections'])) {
        $eventId = (int)$_POST['event_id'];
        $selections = json_decode($_POST['selections'], true);
        if (!$selections || !is_array($selections)) {
            $error = 'Chưa chọn vé';
        } else {
            try {
                $pdo->beginTransaction();
                $subtotal = 0;
                $items = [];
                foreach ($selections as $sel) {
                    $ticketId = (int)($sel['id'] ?? 0);
                    $qty = (int)($sel['qty'] ?? 0);
                    if ($ticketId <= 0 || $qty <= 0) continue;
                    $tk = $pdo->prepare("SELECT * FROM tickets WHERE id = :id AND event_id = :eid AND status='available' FOR UPDATE");
                    $tk->execute(['id' => $ticketId, 'eid' => $eventId]);
                    $ticket = $tk->fetch();
                    if (!$ticket) throw new Exception('Vé không hợp lệ');
                    $available = $ticket['quantity'] - $ticket['sold'];
                    if ($qty > $available) throw new Exception('Không đủ vé cho ' . $ticket['name']);
                    $subtotal += $ticket['price'] * $qty;
                    $items[] = ['id' => $ticketId, 'qty' => $qty, 'price' => $ticket['price']];
                }
                if (!$items) throw new Exception('Chưa chọn vé hợp lệ');
                $fee = (int)round($subtotal * 0.05);
                $discount = 0;
                $total = $subtotal + $fee - $discount;
                $code = 'OT-' . strtoupper(bin2hex(random_bytes(4)));

                $insOrder = $pdo->prepare("INSERT INTO orders (user_id, event_id, order_code, total_amount, service_fee, discount, status) VALUES (:user_id, :event_id, :code, :total, :fee, :discount, 'pending')");
                $insOrder->execute([
                    'user_id' => $user['id'] ?? null,
                    'event_id' => $eventId,
                    'code' => $code,
                    'total' => $total,
                    'fee' => $fee,
                    'discount' => $discount,
                ]);
                $orderId = $pdo->lastInsertId();

                $insItem = $pdo->prepare("INSERT INTO order_items (order_id, ticket_id, quantity, unit_price) VALUES (:order_id, :ticket_id, :qty, :price)");
                $updTicket = $pdo->prepare("UPDATE tickets SET sold = sold + :qty WHERE id = :id");

                foreach ($items as $it) {
                    $insItem->execute([
                        'order_id' => $orderId,
                        'ticket_id' => $it['id'],
                        'qty' => $it['qty'],
                        'price' => $it['price'],
                    ]);
                    $updTicket->execute(['qty' => $it['qty'], 'id' => $it['id']]);
                }

                $pdo->commit();
                header("Location: payment.php?code=" . urlencode($code));
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = $e->getMessage();
            }
        }
    }
}

if (!$order && isset($_GET['code'])) {
    $order = get_order($pdo, $_GET['code'], $user['id'] ?? null);
    if (!$order) {
        $error = 'Không tìm thấy đơn hàng';
    }
}
?>
<?php
$page_title = 'Thanh toán - BuyTix';
include __DIR__ . '/includes/header.php';
?>
<main class="container main-content py-4 payment-page">
  <div class="event-breadcrumb mb-3">
    <a href="index.php">Trang chủ</a>
    <?php if (!empty($order['slug'])): ?>
      <span>/</span>
      <a href="event-detail.php?slug=<?= urlencode($order['slug']) ?>">Sự kiện</a>
    <?php endif; ?>
    <span>/</span>
    <span>Thanh toán</span>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if (!empty($order)): ?>
    <?php $subtotal = 0; foreach ($order['items'] as $it) { $subtotal += $it['unit_price']*$it['quantity']; } ?>
    <div class="row g-4">
      <div class="col-12 col-lg-8 d-flex flex-column gap-4">
        <div class="payment-card p-4">
          <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <div>
              <h3 class="text-white h5 fw-bold mb-1">Thông tin người mua</h3>
              <p class="text-muted small mb-0">Nhập chính xác để nhận vé điện tử qua email.</p>
            </div>
            <div class="d-flex align-items-center gap-2 text-success small">
              <i class="bi bi-shield-lock"></i>
              <span>Thanh toán an toàn</span>
            </div>
          </div>
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label text-muted small">Họ và tên</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['name'] ?? '') ?>" placeholder="Nguyễn Văn A" />
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label text-muted small">Số điện thoại</label>
              <input type="tel" class="form-control" placeholder="0912xxxxxx" />
            </div>
            <div class="col-12">
              <label class="form-label text-muted small">Email nhận vé</label>
              <input type="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" placeholder="email@BuyTix.vn" />
            </div>
          </div>
        </div>

        <div class="payment-card p-4">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
              <h3 class="text-white h5 fw-bold mb-1">Phương thức thanh toán</h3>
              <p class="text-muted small mb-0">Giao dịch được mã hóa, hỗ trợ 24/7.</p>
            </div>
            <?php
              $badgeCls = 'bg-warning text-dark';
              $badgeText = strtoupper($order['status'] ?? 'pending');
              if ($order['status'] === 'paid') {
                  $badgeCls = 'bg-success bg-opacity-25 text-success';
              } elseif (in_array($order['status'], ['cancelled','refunded'], true)) {
                  $badgeCls = 'bg-danger bg-opacity-25 text-danger';
              }
            ?>
            <span class="badge <?= $badgeCls ?> fw-semibold text-uppercase px-3 py-2"><?= $badgeText ?></span>
          </div>

          <div class="row g-3 mb-3 payment-methods" data-method-group>
            <div class="col-12 col-sm-4">
              <button class="payment-method active w-100" type="button" data-method="card">
                <div class="d-flex align-items-center justify-content-between">
                  <span class="fw-bold">Thẻ quốc tế</span>
                  <i class="bi bi-check-circle-fill text-accent"></i>
                </div>
                <p class="text-muted small mb-0">Visa, Mastercard</p>
              </button>
            </div>
            <div class="col-12 col-sm-4">
              <button class="payment-method w-100" type="button" data-method="wallet">
                <span class="fw-bold">Ví điện tử</span>
                <p class="text-muted small mb-0">Momo, ZaloPay</p>
              </button>
            </div>
            <div class="col-12 col-sm-4">
              <button class="payment-method w-100" type="button" data-method="bank">
                <span class="fw-bold">Chuyển khoản</span>
                <p class="text-muted small mb-0">Internet Banking</p>
              </button>
            </div>
          </div>

          <div class="row g-3" data-method-panel="card">
            <div class="col-12">
              <label class="form-label text-muted small">Số thẻ</label>
              <div class="position-relative">
                <input
                  type="text"
                  class="form-control ps-5"
                  placeholder="0000 0000 0000 0000"
                  inputmode="numeric"
                />
                <i class="bi bi-credit-card-2-front position-absolute text-muted" style="left: 12px; top: 50%; transform: translateY(-50%);"></i>
              </div>
            </div>
            <div class="col-6 col-md-4">
              <label class="form-label text-muted small">Ngày hết hạn</label>
              <input type="text" class="form-control" placeholder="MM/YY" inputmode="numeric" />
            </div>
            <div class="col-6 col-md-4">
              <label class="form-label text-muted small">CVV/CVC</label>
              <input type="password" class="form-control" placeholder="123" inputmode="numeric" />
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label text-muted small">Tên chủ thẻ</label>
              <input type="text" class="form-control text-uppercase" placeholder="NGUYEN VAN A" />
            </div>
          </div>

          <div class="row g-3 d-none" data-method-panel="wallet">
            <div class="col-12 col-md-6">
              <label class="form-label text-muted small">Chọn ví</label>
              <select class="form-select">
                <option>Momo</option>
                <option>ZaloPay</option>
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label text-muted small">Số điện thoại ví</label>
              <input type="tel" class="form-control" placeholder="0912xxxxxx" />
            </div>
            <div class="col-12">
              <label class="form-label text-muted small">Ghi chú chuyển tiền</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($order['order_code']) ?>" />
              <small class="text-muted">Nhập đúng nội dung để tự động đối soát.</small>
            </div>
          </div>

          <div class="row g-3 d-none" data-method-panel="bank">
            <div class="col-12 col-md-6">
              <label class="form-label text-muted small">Ngân hàng</label>
              <select class="form-select">
                <option>Vietcombank</option>
                <option>Techcombank</option>
                <option>ACB</option>
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label text-muted small">Số tài khoản</label>
              <input type="text" class="form-control" value="123456789" />
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label text-muted small">Chủ tài khoản</label>
              <input type="text" class="form-control text-uppercase" value="CONG TY BUYTIX" />
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label text-muted small">Nội dung chuyển khoản</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($order['order_code']) ?>" />
            </div>
            <div class="col-12">
              <div class="alert alert-info mb-0 py-2">Hệ thống xác nhận trong 1-2 phút sau khi bạn chuyển khoản.</div>
            </div>
          </div>

        </div>
      </div>

      <div class="col-12 col-lg-4 d-flex flex-column gap-3">
        <div class="timer-banner">
          <i class="bi bi-stopwatch"></i>
          <span>Vé giữ trong: <span id="holdTimer">09:59</span></span>
        </div>

        <div class="payment-summary p-4 rounded-3 position-sticky" style="top: 110px">
          <div class="mb-3">
            <h5 class="text-white fw-bold mb-1">Tóm tắt đơn</h5>
            <p class="text-muted small mb-0">Kiểm tra lại thông tin trước khi thanh toán.</p>
          </div>

          <div class="d-flex align-items-center justify-content-between mb-2">
            <div>
              <p class="text-muted small mb-0">Mã đơn hàng</p>
              <h6 class="text-white mb-0"><?= htmlspecialchars($order['order_code']) ?></h6>
            </div>
            <?php
              $badgeCls = 'bg-warning text-dark';
              $badgeText = 'PENDING';
              if ($order['status'] === 'paid') {
                  $badgeCls = 'bg-success bg-opacity-25 text-success';
                  $badgeText = 'PAID';
              } elseif (in_array($order['status'], ['cancelled','refunded'], true)) {
                  $badgeCls = 'bg-danger bg-opacity-25 text-danger';
                  $badgeText = 'INACTIVE';
              }
            ?>
            <span class="badge <?= $badgeCls ?> fw-semibold"><?= $badgeText ?></span>
          </div>

          <div class="event-card-panel mb-3">
            <h6 class="text-white fw-semibold mb-1">
              <?= htmlspecialchars($order['event_title'] ?? 'Đơn hàng ' . $order['order_code']) ?>
            </h6>
            <p class="text-muted small mb-1">
              <i class="bi bi-calendar-event text-accent"></i>
              <?= $order['start_at'] ? date('H:i d/m/Y', strtotime($order['start_at'])) : 'Thời gian cập nhật sau' ?>
            </p>
            <p class="text-muted small mb-0">
              <i class="bi bi-geo-alt text-accent"></i>
              <?= htmlspecialchars($order['location'] ?? 'Địa điểm đang cập nhật') ?>
            </p>
          </div>

          <div class="d-flex flex-column gap-2 mb-3">
            <?php foreach ($order['items'] as $it): ?>
              <div class="summary-item">
                <span class="text-muted"><?= htmlspecialchars($it['name']) ?> (x<?= $it['quantity'] ?>)</span>
                <span class="text-white fw-semibold"><?= money_fmt($it['unit_price'] * $it['quantity']) ?></span>
              </div>
            <?php endforeach; ?>
            <?php if ((int)$order['service_fee'] > 0): ?>
              <div class="summary-item">
                <span class="text-muted">Phí dịch vụ</span>
                <span class="text-white fw-semibold"><?= money_fmt((int)$order['service_fee']) ?></span>
              </div>
            <?php endif; ?>
            <?php if ((int)$order['discount'] > 0): ?>
              <div class="summary-item text-success">
                <span>Mã giảm giá</span>
                <span class="fw-semibold">-<?= money_fmt((int)$order['discount']) ?></span>
              </div>
            <?php endif; ?>
          </div>

          <div class="border-top border-white-10 pt-2 mb-3 d-flex justify-content-between align-items-center">
            <span class="text-white fw-bold">Tổng cộng</span>
            <span class="text-accent fw-bold fs-5"><?= money_fmt((int)$order['total_amount']) ?></span>
          </div>

          <form method="post" class="input-group mb-3">
            <input
              type="text"
              class="form-control"
              placeholder="Mã giảm giá"
              aria-label="Mã giảm giá"
              name="discount_code"
              value=""
            />
            <input type="hidden" name="order_code" value="<?= htmlspecialchars($order['order_code']) ?>" />
            <button class="btn btn-outline-light" type="submit">Áp dụng</button>
          </form>

          <?php if ($order['status'] === 'pending'): ?>
            <form method="post" class="d-grid">
              <input type="hidden" name="pay_code" value="<?= htmlspecialchars($order['order_code']) ?>" />
              <button class="btn btn-accent fw-bold py-2" type="submit">
                <i class="bi bi-lock"></i> Thanh toán <?= money_fmt((int)$order['total_amount']) ?>
              </button>
            </form>
            <p class="text-muted small mt-2 mb-0 text-center">
              Bấm Thanh toán nghĩa là bạn đồng ý với Điều khoản dịch vụ của BuyTix.
            </p>
          <?php else: ?>
            <div class="alert alert-success mb-2 py-2 px-3 d-flex align-items-center gap-2">
              <i class="bi bi-check-circle-fill"></i>
              <span>Đơn hàng đã được thanh toán.</span>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php else: ?>
    <p class="text-muted">Chưa có đơn hàng để thanh toán.</p>
  <?php endif; ?>
</main>
<script>
  (() => {
    const methodButtons = Array.from(
      document.querySelectorAll("[data-method-group] .payment-method")
    );
    const panels = Array.from(document.querySelectorAll("[data-method-panel]"));
    const setMethod = (method) => {
      methodButtons.forEach((btn) =>
        btn.classList.toggle("active", btn.dataset.method === method)
      );
      panels.forEach((panel) =>
        panel.classList.toggle("d-none", panel.dataset.methodPanel !== method)
      );
    };
    methodButtons.forEach((btn) => {
      btn.addEventListener("click", () => setMethod(btn.dataset.method));
    });
    if (methodButtons.length) {
      setMethod(
        methodButtons.find((b) => b.classList.contains("active"))?.dataset
          .method || methodButtons[0].dataset.method
      );
    }

    const timerEl = document.getElementById("holdTimer");
    if (!timerEl) return;
    let remaining = 10 * 60; // 10 minutes
    const tick = () => {
      const m = Math.floor(remaining / 60)
        .toString()
        .padStart(2, "0");
      const s = (remaining % 60).toString().padStart(2, "0");
      timerEl.textContent = `${m}:${s}`;
      if (remaining > 0) {
        remaining -= 1;
        requestAnimationFrame(() => setTimeout(tick, 1000));
      }
    };
    tick();
  })();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
