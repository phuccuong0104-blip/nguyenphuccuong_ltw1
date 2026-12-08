
<?php

// Gọi file Student.php
require __DIR__ . '/classes/Student.php';

// Tạo đối tượng sinh viên thứ nhất
$student1 = new Student(
    "221001",
    "Nguyen Van A",
    "Nam",
    2005,
    8.5,
    9.0,
    8.0
);

// Tạo đối tượng sinh viên thứ hai
$student2 = new Student(
    "221002",
    "Tran Thi B",
    "Nu",
    2004,
    9.0,
    8.5,
    9.5
);

// Tạo đối tượng sinh viên thứ ba
$student3 = new Student(
    "221003",
    "Le Van C",
    "Nam",
    2005,
    7.5,
    8.0,
    8.5
);

// Đưa các sinh viên vào một danh sách
$students = [$student1, $student2, $student3];

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2 class="text-center mb-4">DANH SÁCH SINH VIÊN</h2>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Giới tính</th>
                <th>Năm sinh</th>
                <th>Điểm HTML</th>
                <th>Điểm CSS</th>
                <th>Điểm PHP</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($students as $student): ?>

            <tr>
                <td><?= htmlspecialchars($student->studentId) ?></td>
                <td><?= htmlspecialchars($student->fullName) ?></td>
                <td><?= htmlspecialchars($student->gender) ?></td>
                <td><?= $student->birthYear ?></td>
                <td><?= $student->scoreHtml ?></td>
                <td><?= $student->scoreCss ?></td>
                <td><?= $student->scorePhp ?></td>
            </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

</body>
</html>