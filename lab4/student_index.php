<?php
require_once __DIR__ . "/dao/studentDAO.php";

$studentDAO = new StudentDAO();
$students = $studentDAO->getAll();

require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Danh sách sinh viên</h2>
        <a href="student_add.php" class="btn btn-primary">Thêm sinh viên</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ và tên</th>
                <th>Điện thoại</th>
                <th>Giới tính</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($students)): ?>
                <?php foreach ($students as $index => $sv): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($sv->studentCode) ?></td>
                        <td><?= htmlspecialchars($sv->fullName) ?></td>
                        <td><?= htmlspecialchars($sv->phone ?? "") ?></td>
                        <td><?= htmlspecialchars($sv->gender) ?></td>
                        <td>
                            <a href="student_detail.php?id=<?= $sv->id ?>" class="btn btn-info btn-sm">Chi tiết</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Chưa có dữ liệu sinh viên.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>
<?php
require_once __DIR__ . "/includes/footer.php";
?>
<form action="student_delete.php" method="post" class="d-inline"
      onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này không?');">
    <input type="hidden" name="id" value="<?= $sv->id ?>">
    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
</form>