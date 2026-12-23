<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Student.php';

// Khởi tạo danh sách 11 sinh viên bằng class Student
$rawData = [
    ['SV001', 'Nguyễn Phúc Cường',  'Nam',  2005, 8.5, 8.0, 9.0, 'CNTT1'],
    ['SV002', 'Trần Thị Mai Anh',   'Nữ',   2006, 9.0, 8.5, 8.5, 'CNTT1'],
    ['SV003', 'Lê Hoàng Minh',      'Nam',  2004, 7.5, 8.0, 7.5, 'CNTT2'],
    ['SV004', 'Phạm Ngọc Thảo Vy',  'Nữ',   2005, 8.5, 9.0, 8.5, 'KTPM1'],
    ['SV005', 'Đỗ Tuấn Kiệt',       'Nam',  2004, 7.0, 7.5, 8.0, 'KTPM1'],
    ['SV006', 'Võ Thị Khánh Linh',  'Nữ',   2006, 9.5, 9.0, 9.0, 'CNTT2'],
    ['SV007', 'Huỳnh Đức Thắng',    'Nam',  2005, 8.0, 7.5, 8.5, 'CNTT1'],
    ['SV008', 'Bùi Phương Thảo',    'Nữ',   2005, 8.5, 8.5, 9.0, 'KTPM1'],
    ['SV009', 'Ngô Quang Huy',      'Nam',  2004, 7.5, 8.0, 8.0, 'CNTT2'],
    ['SV010', 'Phan Gia Bảo',       'Khác', 2006, 8.0, 8.5, 8.0, 'CNTT1'],
    ['SV011', 'Đặng Mỹ Duyên',     'Nữ',   2005, 9.0, 9.0, 9.5, 'KTPM1'],
];

$students = [];
foreach ($rawData as [$id, $name, $gender, $year, $html, $css, $php, $class]) {
    $st = new Student($id, $name, $gender, $year, $html, $css, $php);
    $st->mclass = $class;
    $students[] = $st;
}

$validGenders = ['Nam', 'Nữ', 'Khác'];
$validClasses = ['CNTT1', 'CNTT2', 'KTPM1'];

$keyword = trim($_GET['keyword'] ?? '');
$gender  = trim($_GET['gender'] ?? '');
$mclass  = trim($_GET['mclass'] ?? '');
$errors  = [];

// Kiểm tra tính hợp lệ của dữ liệu đầu vào
if (mb_strlen($keyword, 'UTF-8') > 100) {
    $errors[] = "Từ khóa họ tên không được vượt quá 100 ký tự.";
}
if ($gender !== '' && !in_array($gender, $validGenders, true)) {
    $errors[] = "Giới tính lọc không hợp lệ.";
}
if ($mclass !== '' && !in_array($mclass, $validClasses, true)) {
    $errors[] = "Lớp lọc không hợp lệ.";
}

// Lọc danh sách sinh viên nếu hợp lệ
$results = [];
if (empty($errors)) {
    foreach ($students as $st) {
        if ($keyword !== '' && mb_stripos($st->fullName, $keyword, 0, 'UTF-8') === false) {
            continue;
        }
        if ($gender !== '' && $st->gender !== $gender) {
            continue;
        }
        if ($mclass !== '' && ($st->mclass ?? '') !== $mclass) {
            continue;
        }
        $results[] = $st;
    }
}
?>

<section class="mb-5">
    <div class="card shadow-sm mb-4 mx-auto" style="max-width: 850px;">
        <div class="card-header bg-primary text-white">
            <h2 class="h5 mb-0">Tìm kiếm sinh viên</h2>
        </div>
        <div class="card-body">
            <form action="student-search.php" method="get" class="row g-3">
                <div class="col-md-5">
                    <label for="keyword" class="form-label">Họ và tên</label>
                    <input type="text" class="form-control" id="keyword" name="keyword"
                           placeholder="Nhập họ tên cần tìm..."
                           value="<?= htmlspecialchars($keyword) ?>">
                </div>

                <div class="col-md-3">
                    <label for="gender" class="form-label">Giới tính</label>
                    <select class="form-select" id="gender" name="gender">
                        <option value="" <?= ($gender === '') ? 'selected' : '' ?>>-- Tất cả --</option>
                        <option value="Nam"  <?= ($gender === 'Nam')  ? 'selected' : '' ?>>Nam</option>
                        <option value="Nữ"   <?= ($gender === 'Nữ')   ? 'selected' : '' ?>>Nữ</option>
                        <option value="Khác" <?= ($gender === 'Khác') ? 'selected' : '' ?>>Khác</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="mclass" class="form-label">Lớp</label>
                    <select class="form-select" id="mclass" name="mclass">
                        <option value="" <?= ($mclass === '') ? 'selected' : '' ?>>-- Tất cả lớp --</option>
                        <option value="CNTT1" <?= ($mclass === 'CNTT1') ? 'selected' : '' ?>>CNTT1</option>
                        <option value="CNTT2" <?= ($mclass === 'CNTT2') ? 'selected' : '' ?>>CNTT2</option>
                        <option value="KTPM1" <?= ($mclass === 'KTPM1') ? 'selected' : '' ?>>KTPM1</option>
                    </select>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                    <a href="student-search.php" class="btn btn-outline-secondary">Xóa bộ lọc</a>
                </div>
            </form>
        </div>
    </div>

    <div class="mx-auto" style="max-width: 1000px;">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <p class="mb-2">
                Số lượng sinh viên tìm được: <strong><?= count($results) ?></strong>
            </p>

            <?php if (count($results) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>MSSV</th>
                                <th>Họ và tên</th>
                                <th>Giới tính</th>
                                <th>Năm sinh</th>
                                <th>Lớp</th>
                                <th>HTML</th>
                                <th>CSS</th>
                                <th>PHP</th>
                                <th>Tổng điểm</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $st): ?>
                                <tr>
                                    <td><?= htmlspecialchars($st->studentId) ?></td>
                                    <td><?= htmlspecialchars($st->fullName) ?></td>
                                    <td><?= htmlspecialchars($st->gender) ?></td>
                                    <td><?= htmlspecialchars((string)$st->birthYear) ?></td>
                                    <td><?= htmlspecialchars($st->mclass ?? '') ?></td>
                                    <td><?= htmlspecialchars((string)$st->scoreHtml) ?></td>
                                    <td><?= htmlspecialchars((string)$st->scoreCss) ?></td>
                                    <td><?= htmlspecialchars((string)$st->scorePhp) ?></td>
                                    <td><strong><?= htmlspecialchars((string)$st->getTotalScore()) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mb-0">
                    Không tìm thấy sinh viên nào phù hợp với điều kiện tìm kiếm.
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>