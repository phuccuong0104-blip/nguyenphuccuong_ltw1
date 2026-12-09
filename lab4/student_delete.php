<?php
require_once __DIR__ . "/dao/studentDAO.php";

$studentDAO = new StudentDAO();
$message = "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: student_index.php");
    exit;
}

if (!isset($_POST["id"]) || !is_numeric($_POST["id"])) {
    $message = "ID sinh viên không hợp lệ!";
} else {
    $id = (int)$_POST["id"];
    $student = $studentDAO->getById($id);

    if ($student === null) {
        $message = "Không tìm thấy sinh viên cần xóa!";
    } else {
        if ($studentDAO->delete($id)) {
            header("Location: student_index.php");
            exit;
        } else {
            $message = "Xóa sinh viên thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <div class="alert alert-danger">
        <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
    </div>
    <a href="student_index.php" class="btn btn-secondary">Quay lại danh sách</a>
</main>
<?php
require_once __DIR__ . "/includes/footer.php";
?>