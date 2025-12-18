<?php
$lab_options = [
    'lab2' => ['dir' => 'lab02', 'title' => 'lab2'],
    'lab3' => ['dir' => 'lab03', 'title' => 'lab3'],
    'lab4' => ['dir' => 'lab04', 'title' => 'lab4'],
    'lab5' => ['dir' => 'lab05', 'title' => 'lab5'],
    'lab6' => ['dir' => 'lab06', 'title' => 'lab6'],
    'lab8' => ['dir' => 'lab08', 'title' => 'lab8'],
];

$selected_key = $_GET['lab'] ?? '';
$selected_lab = $lab_options[$selected_key] ?? null;

if ($selected_lab) {
    $page_title = 'Nội dung ' . strtoupper($selected_lab['title']);
} else {
    $page_title = 'Lab thực hành';
}

/**
 * Encode a relative path for use in URLs while keeping sub-directories.
 */
function build_public_path(string $relative_path): string
{
    $normalized = str_replace('\\', '/', $relative_path);
    $segments = array_filter(explode('/', $normalized), 'strlen');
    $encoded_segments = array_map('rawurlencode', $segments);
    return implode('/', $encoded_segments);
}

$lab_items = [];
$lab_dir = null;
$base_web_path = null;

if ($selected_lab) {
    $lab_dir = __DIR__ . '/lab/' . $selected_lab['dir'];
    $base_web_path = 'lab/' . $selected_lab['dir'];

    if (is_dir($lab_dir)) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($lab_dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $fs_item) {
            $relative = substr($fs_item->getPathname(), strlen($lab_dir) + 1);
            $lab_items[] = [
                'path' => str_replace('\\', '/', $relative),
                'is_dir' => $fs_item->isDir(),
            ];
        }

        usort($lab_items, function (array $a, array $b) {
            if ($a['is_dir'] !== $b['is_dir']) {
                return $a['is_dir'] ? -1 : 1;
            }
            return strcasecmp($a['path'], $b['path']);
        });
    }
}

include __DIR__ . '/includes/header.php';
?>
<main class="container main-content py-5">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <p class="text-white-50 mb-1">Thư mục lab</p>
      <h1 class="text-white h3 mb-0">
        <?= $selected_lab ? 'Nội dung ' . htmlspecialchars($selected_lab['title']) : 'Chọn lab' ?>
      </h1>
    </div>
    <div class="d-flex align-items-center gap-2">
      <a class="btn btn-outline-light" href="labthuchanh.php">&larr; Danh sách lab</a>
      <a class="btn btn-outline-light" href="index.php">Trang chủ</a>
    </div>
  </div>

  <?php if (!$selected_lab): ?>
    <div class="alert alert-warning" role="alert">
      Vui lòng chọn một lab hợp lệ từ danh sách.
    </div>
  <?php elseif (!is_dir($lab_dir)): ?>
    <div class="alert alert-danger" role="alert">
      Không tìm thấy thư mục cho <?= htmlspecialchars($selected_lab['title']) ?>.
    </div>
  <?php else: ?>
    <div class="card bg-dark border-white-10">
      <div class="card-body">
        <?php if (empty($lab_items)): ?>
          <p class="mb-0 text-white-50">Thư mục này hiện chưa có tệp nào.</p>
        <?php else: ?>
          <div class="list-group list-group-flush">
            <?php foreach ($lab_items as $item): ?>
              <?php if ($item['is_dir']): ?>
                <div class="list-group-item bg-transparent text-white d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-folder-fill text-warning"></i>
                    <span><?= htmlspecialchars($item['path']) ?></span>
                  </div>
                  <span class="badge text-bg-secondary">Thư mục</span>
                </div>
              <?php else: ?>
                <?php
                  $file_url = $base_web_path . '/' . build_public_path($item['path']);
                ?>
                <a
                  class="list-group-item list-group-item-action bg-transparent text-white d-flex align-items-center justify-content-between"
                  href="<?= htmlspecialchars($file_url) ?>"
                  target="_blank"
                  rel="noreferrer"
                >
                  <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-text"></i>
                    <span><?= htmlspecialchars($item['path']) ?></span>
                  </div>
                  <span class="badge text-bg-info text-uppercase">Xem</span>
                </a>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
