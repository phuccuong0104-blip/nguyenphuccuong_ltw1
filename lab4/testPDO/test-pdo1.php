<?php
$host = "localhost";
$port = 3306;
$database = "nguyenphuccuong_mydb1"; // Tên DB trong MySQL (kiểm tra lại trong phpMyAdmin)
$username = "root";
$password = "";

$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);

    // Thiết lập chế độ báo lỗi dạng ngoại lệ
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối MySQL thành công!<br>";

    // Truy vấn dữ liệu từ bảng students
    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<pre>";
    print_r($students);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    // Giải phóng statement và đóng kết nối PDO
    $stmt = null;
    $conn = null;
}