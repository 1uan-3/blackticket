<?php
$page_title = 'Lab thực hành';

$lab_links = [
    'lab2' => 'lab2',
    'lab3' => 'lab3',
    'lab4' => 'lab4',
    'lab5' => 'lab5',
    'lab6' => 'lab6',
    'lab8' => 'lab8',
];

include __DIR__ . '/includes/header.php';
?>
<main class="container main-content py-5">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="text-white h3 mb-2">Lab thực hành</h1>
      <p class="text-white-50 mb-0">Chọn lab để xem nội dung trong thư mục <code>lab</code>.</p>
    </div>
    <a class="btn btn-outline-light" href="index.php">Quay lại trang chủ</a>
  </div>

  <div class="row g-3">
    <?php foreach ($lab_links as $key => $label): ?>
      <div class="col-12 col-md-4 col-lg-3">
        <a class="btn btn-accent w-100 text-start py-3" href="lab-view.php?lab=<?= urlencode($key) ?>">
          <div class="d-flex align-items-center justify-content-between">
            <span class="fw-semibold text-uppercase"><?= htmlspecialchars($label) ?></span>
            <i class="bi bi-arrow-right-short fs-4"></i>
          </div>
          <small class="text-white-50">Xem nhanh các bài trong thư mục <?= htmlspecialchars($label) ?>.</small>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
