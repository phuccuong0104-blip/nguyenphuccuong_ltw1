<?php
require_once __DIR__ . "/dao/studentDAO.php";

$studentDAO = new StudentDAO();
$errors = [];
$message = "";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = $studentDAO->getById($id);

if ($student === null) {
    require_once __DIR__ . "/includes/header.php";
    echo '<main class="container my-5"><div class="alert alert-warning">Không tìm thấy sinh viên cần cập nhật!</div><a href="student_index.php" class="btn btn-secondary">Quay lại</a></main>';
    require_once __DIR__ . "/includes/footer.php";
    exit;
}

$studentCode = $student->studentCode ?? "";
$fullName = $student->fullName ?? "";
$phone = $student->phone ?? "";
$gender = $student->gender ?? "Nam";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = trim($_POST["gender"] ?? "Nam");

    if ($studentCode === "") {
        $errors[] = "Mã sinh viên không được để trống.";
    }
    if ($fullName === "") {
        $errors[] = "Họ và tên không được để trống.";
    }
    if (!in_array($gender, ["Nam", "Nữ", "Nu"], true)) {
        $errors[] = "Giới tính không hợp lệ.";
    }

    if (empty($errors)) {
        $updatedStudent = new Student($studentCode, $fullName, $phone, $gender);
        $updatedStudent->id = $id;

        if ($studentDAO->update($updatedStudent)) {
            header("Location: student_index.php");
            exit;
        } else {
            $message = "Cập nhật sinh viên thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <section class="mb-5">
        <h2 class="mb-4">Cập nhật sinh viên</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($message !== ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Mã sinh viên</label>
                <input type="text" name="studentCode" class="form-control"
                       value="<?= htmlspecialchars($studentCode, ENT_QUOTES, "UTF-8") ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="fullName" class="form-control"
                       value="<?= htmlspecialchars($fullName, ENT_QUOTES, "UTF-8") ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= htmlspecialchars($phone, ENT_QUOTES, "UTF-8") ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Giới tính</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" id="editNam" value="Nam"
                           <?= ($gender === "Nam") ? "checked" : "" ?>>
                    <label class="form-check-label" for="editNam">Nam</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" id="editNu" value="Nữ"
                           <?= (in_array($gender, ["Nữ", "Nu"], true)) ? "checked" : "" ?>>
                    <label class="form-check-label" for="editNu">Nữ</label>
                </div>
            </div>

            <button type="submit" class="btn btn-warning">Cập nhật</button>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </section>
</main>
<?php
require_once __DIR__ . "/includes/footer.php";
?>