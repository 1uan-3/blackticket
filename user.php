<?php
$page_title = 'Tài khoản của tôi - BuyTix';
require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';
require_login();
$user = current_user();

include __DIR__ . '/includes/header.php';
?>
<main class="container main-content py-4 account-page">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <p class="text-muted small mb-1">Quản lý thông tin và bảo mật tài khoản</p>
      <h1 class="h3 fw-bold mb-0">Tài khoản của tôi</h1>
    </div>
    <a class="btn btn-outline-light btn-sm d-flex align-items-center gap-2" href="index.php">
      <i class="bi bi-arrow-left"></i>
      Trở về trang chủ
    </a>
  </div>

  <div class="row g-4">
    <div class="col-12 col-lg-4">
      <div class="account-sidebar p-4 h-100 d-flex flex-column gap-3">
        <div class="d-flex align-items-center gap-3">
          <div
            class="profile-avatar-xl"
            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAM7GGi6EW9LWm7_I5brXDaWk6nTzW5qgVJuKRbOKKVZihlLi7zm8Zu0oSjT6heauFDVlKgowU-opw74Aml8bAKiugCTK7n24p68iUdRYld2pcGtqcjXxjSOcteLChXDb9pvhkvdYaAgYuF15v5CTbpZfFX5gxj-wrf0BM0Vd7wkeTBuKC1BBi-crguy3zF250VbXS9NsUdqWGd4gQ0f6JtiBHWE35LQ4m-g4mcy7Tr02r0RZYh2elLP6XULWScJn0KQB1GytIG_DQg');"
            aria-label="Ảnh đại diện người dùng"
          ></div>
          <div class="flex-grow-1">
            <p class="text-white fw-semibold mb-1"><?= htmlspecialchars($user['name']) ?></p>
            <p class="text-muted small mb-2"><?= htmlspecialchars($user['email']) ?></p>
            <span class="badge rounded-pill bg-accent-subtle text-white fw-semibold">
              Thành viên Premium
            </span>
          </div>
        </div>

        <div class="account-nav">
          <a class="account-link active" href="user.php">
            <i class="bi bi-person-fill"></i>
            Hồ sơ của tôi
          </a>
          <a class="account-link" href="#">
            <i class="bi bi-shield-lock"></i>
            Đổi mật khẩu
          </a>
          <a class="account-link" href="cart.php">
            <i class="bi bi-ticket-perforated"></i>
            Vé của tôi
          </a>
          <a class="account-link" href="#">
            <i class="bi bi-gear"></i>
            Cài đặt
          </a>
        </div>

        <a class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2" href="logout.php">
          <i class="bi bi-box-arrow-right"></i> Đăng xuất
        </a>
      </div>
    </div>

    <div class="col-12 col-lg-8 d-flex flex-column gap-3">
      <div class="account-card p-4">
        <div class="d-flex align-items-start justify-content-between gap-2 flex-wrap mb-3">
          <div>
            <h5 class="text-white mb-1 fw-bold">Thông tin cá nhân</h5>
            <p class="text-muted small mb-0">Cập nhật thông tin hiển thị trên vé và hóa đơn.</p>
          </div>
          <button class="btn btn-outline-light btn-sm">
            <i class="bi bi-camera"></i> Thay đổi ảnh
          </button>
        </div>

        <form class="row g-3">
          <div class="col-12 col-md-6">
            <label class="form-label text-muted small">Họ và tên</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label text-muted small">Số điện thoại</label>
            <input type="tel" class="form-control" value="+84 123 456 789" />
          </div>
          <div class="col-12">
            <label class="form-label text-muted small">Email</label>
            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label text-muted small">Thành phố</label>
            <select class="form-select">
              <option>Hồ Chí Minh</option>
              <option>Hà Nội</option>
              <option>Đà Nẵng</option>
              <option>Khác</option>
            </select>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label text-muted small">Ngày sinh</label>
            <input type="date" class="form-control" value="1995-06-12" />
          </div>
          <div class="col-12">
            <label class="form-label text-muted small mb-2">Sở thích</label>
            <div class="d-flex flex-wrap gap-2">
              <span class="pill">Âm nhạc</span>
              <span class="pill">Hội họa</span>
              <span class="pill">Công nghệ</span>
              <span class="pill">Thể thao</span>
            </div>
          </div>
          <div class="col-12 d-flex justify-content-end gap-2 pt-2">
            <button type="button" class="btn btn-outline-light">Hủy</button>
            <button type="submit" class="btn btn-accent fw-bold">Lưu thay đổi</button>
          </div>
        </form>
      </div>

      <div class="account-card p-4">
        <div class="d-flex align-items-start justify-content-between gap-2 flex-wrap mb-3">
          <div>
            <h5 class="text-white mb-1 fw-bold">Bảo mật</h5>
            <p class="text-muted small mb-0">
              Đổi mật khẩu và kiểm tra cài đặt đăng nhập an toàn.
            </p>
          </div>
        </div>

        <form class="row g-3">
          <div class="col-12 col-md-6">
            <label class="form-label text-muted small">Mật khẩu hiện tại</label>
            <input type="password" class="form-control" placeholder="••••••••" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label text-muted small">Mật khẩu mới</label>
            <input type="password" class="form-control" placeholder="Mật khẩu mới" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label text-muted small">Xác nhận mật khẩu</label>
            <input type="password" class="form-control" placeholder="Nhập lại mật khẩu" />
          </div>
          <div class="col-12 d-flex justify-content-end gap-2 pt-2">
            <button type="button" class="btn btn-outline-light">Hủy</button>
            <button type="submit" class="btn btn-accent fw-bold">Cập nhật mật khẩu</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
