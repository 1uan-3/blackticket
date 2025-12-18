<?php
$page_title = 'Trang chủ BuyTix';
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';

$stmt = $pdo->query("SELECT id, title, slug, category, start_at, location, poster_url FROM events WHERE status IN ('onsale','upcoming') ORDER BY start_at LIMIT 12");
$events = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<main class="container main-content py-4">
  <div class="d-flex justify-content-end mb-3">
    <a class="btn btn-accent" href="labthuchanh.php">labthuchanh</a>
  </div>

  <section class="hero-section">
    <div class="hero-track drag-scroll">
      <?php foreach ($events as $ev): ?>
        <div class="hero-card">
          <div
            class="hero-thumb"
            style="background-image: url('<?= htmlspecialchars($ev['poster_url'] ?: '') ?>');"
          ></div>
          <div class="hero-body">
            <div>
              <p class="hero-title"><?= htmlspecialchars($ev['title']) ?></p>
              <p class="hero-meta">
                <?= $ev['start_at'] ? date('d/m/Y', strtotime($ev['start_at'])) : '' ?> - <?= htmlspecialchars($ev['location'] ?? '') ?>
              </p>
            </div>
            <a class="btn btn-accent w-100" href="event-detail.php?slug=<?= urlencode($ev['slug']) ?>">Xem chi tiết</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="mt-5">
    <h2 class="section-title">Sự kiện nổi bật</h2>
    <div class="featured-track drag-scroll">
      <?php foreach ($events as $ev): ?>
        <a class="event-card event-card-link" href="event-detail.php?slug=<?= urlencode($ev['slug']) ?>">
          <div
            class="event-thumb"
            style="background-image: url('<?= htmlspecialchars($ev['poster_url'] ?: '') ?>');"
          ></div>
          <p class="event-title mt-2 mb-1"><?= htmlspecialchars($ev['title']) ?></p>
          <p class="event-meta"><?= $ev['start_at'] ? date('d/m/Y', strtotime($ev['start_at'])) : '' ?> - <?= htmlspecialchars($ev['location'] ?? '') ?></p>
          <p class="event-price text-info">Mở bán</p>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>

