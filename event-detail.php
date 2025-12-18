<?php
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM events WHERE slug = :slug LIMIT 1");
$stmt->execute(['slug' => $slug]);
$event = $stmt->fetch();
if (!$event) {
    http_response_code(404);
    echo "Không tìm thấy sự kiện";
    exit;
}

$ticketsStmt = $pdo->prepare("SELECT * FROM tickets WHERE event_id = :id AND status='available' ORDER BY display_order");
$ticketsStmt->execute(['id' => $event['id']]);
$tickets = $ticketsStmt->fetchAll();

$page_title = $event['title'];
include __DIR__ . '/includes/header.php';
?>
<main class="container main-content py-4 event-detail">
  <div class="event-breadcrumb mb-4">
    <a href="index.php">Trang chủ</a>
    <span>/</span>
    <a href="index.php">Sự kiện</a>
    <span>/</span>
    <span><?= htmlspecialchars($event['title']) ?></span>
  </div>

  <div class="row g-4 align-items-stretch">
    <div class="col-12 col-lg-5">
      <div
        class="event-hero-image"
        style="background-image: url('<?= htmlspecialchars($event['poster_url'] ?: '') ?>');"
      ></div>
    </div>
    <div class="col-12 col-lg-7 d-flex flex-column gap-3">
      <h1 class="display-6 fw-bold mb-2 text-white"><?= htmlspecialchars($event['title']) ?></h1>

      <div class="d-flex flex-column gap-3">
        <div class="d-flex gap-3">
          <div class="detail-icon">
            <i class="bi bi-calendar-event"></i>
          </div>
          <div>
            <p class="text-muted small mb-1">Thời gian</p>
            <p class="mb-0 fw-semibold"><?= $event['start_at'] ? date('H:i, l, d/m/Y', strtotime($event['start_at'])) : '' ?></p>
          </div>
        </div>

        <div class="d-flex gap-3">
          <div class="detail-icon">
            <i class="bi bi-geo-alt"></i>
          </div>
          <div>
            <p class="text-muted small mb-1">Địa điểm</p>
            <p class="mb-0 fw-semibold">
              <?= htmlspecialchars($event['location'] ?? '') ?>
            </p>
          </div>
        </div>
      </div>

      <div class="mt-auto">
        <a class="btn btn-accent px-4 py-3 fw-bold w-100 w-lg-auto" href="choose-ticket.php?event=<?= $event['id'] ?>">Mua vé ngay</a>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>

