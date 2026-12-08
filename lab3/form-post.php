<?php
require_once __DIR__ . '/includes/header.php';

$fullname = '';
$age = '';
$email = '';
$gender = '1';
$genderText = 'Nam';
$mclass = '';

if (isset($_POST['fullname'])) {
    // Nhận dữ liệu từ Form (POST)
    $fullname = $_POST['fullname'] ?? '';
    $age      = $_POST['age'] ?? '';
    $email    = $_POST['email'] ?? '';
    $gender   = $_POST['gender'] ?? '1';
    $mclass   = $_POST['mclass'] ?? '';

    // Xác định giới tính
    $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
}
?>

<section class="mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
    <h2>Thông tin sinh viên</h2>

    <form action="form-post.php" method="post">
        <div class="mb-3">
            <label for="fullname" class="form-label">Họ và tên</label>
            <input type="text" class="form-control"
                   id="fullname" name="fullname"
                   value="<?= htmlspecialchars($fullname) ?>" required>
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Tuổi</label>
            <input type="number" class="form-control"
                   id="age" name="age" min="1" max="150"
                   value="<?= htmlspecialchars($age) ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control"
                   id="email" name="email"
                   value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="mb-3 mt-3">
            <label class="form-label d-block">Giới tính:</label>
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="gender1" name="gender" value="1"
                       <?= ($gender == "1") ? 'checked' : '' ?>>
                <label class="form-check-label" for="gender1">Nam</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="gender2" name="gender" value="2"
                       <?= ($gender == "2") ? 'checked' : '' ?>>
                <label class="form-check-label" for="gender2">Nữ</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="gender3" name="gender" value="3"
                       <?= ($gender == "3") ? 'checked' : '' ?>>
                <label class="form-check-label" for="gender3">Khác</label>
            </div>
        </div>

        <div class="mb-3">
            <label for="mclass" class="form-label">Lớp</label>
            <select class="form-select" id="mclass" name="mclass" required>
                <option value="" disabled <?= ($mclass === '') ? 'selected' : '' ?>>-- Chọn lớp --</option>
                <option value="CNTT1" <?= ($mclass === 'CNTT1') ? 'selected' : '' ?>>CNTT1</option>
                <option value="CNTT2" <?= ($mclass === 'CNTT2') ? 'selected' : '' ?>>CNTT2</option>
                <option value="KTPM1" <?= ($mclass === 'KTPM1') ? 'selected' : '' ?>>KTPM1</option>
            </select>
        </div>

        <div class="d-flex justify-content-center gap-3">
            <button type="submit" class="btn btn-primary">
                Gửi
            </button>
            <button type="reset" class="btn btn-secondary">
                Làm lại
            </button>
        </div>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <div class="card mt-4">
            <div class="card-header bg-primary text-white">
                Thông tin đã nhập
            </div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th>Họ và tên</th>
                        <td><?= htmlspecialchars($fullname) ?></td>
                    </tr>
                    <tr>
                        <th>Tuổi</th>
                        <td><?= htmlspecialchars($age) ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?= htmlspecialchars($email) ?></td>
                    </tr>
                    <tr>
                        <th>Giới tính</th>
                        <td><?= htmlspecialchars($genderText) ?></td>
                    </tr>
                    <tr>
                        <th>Lớp</th>
                        <td><?= htmlspecialchars($mclass) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>