<?php
require_once __DIR__ . "/functions/common.php";
$laptops = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000],
];

$accessories = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 20, "price" => 320000],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    ...
</head>
<body>
    ...
    <main class="container my-4">
        <section>
            <?php showProductTable($laptops, "Danh sách Laptop"); ?>
        </section>

        <section class="mt-5">
            <?php showProductTable($accessories, "Danh sách Phụ kiện máy tính"); ?>
        </section>
    </main>
    ...
</body>
</html>
<h6>Liên kết</h6>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-secondary text-decoration-none">Liên kết 1</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none">Liên kết 2</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none">Liên kết 3</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none">Liên kết 4</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h6>Thông tin sinh viên</h6>
                    <p class="small text-secondary mb-1">Họ tên: Nguyen Phuc Cuong</p>
                    <p class="small text-secondary mb-1">MSSV: 2125110090</p>
                    <p class="small text-secondary mb-0">Email: phuccuong0104@example.com</p>
                </div>
            </div>
            <hr class="border-secondary">
            <p class="text-center small text-secondary mb-0">© 2026 Website PHP. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
