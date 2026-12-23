
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Trang chủ</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- CSS riêng -->
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<!-- HEADER / NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="#">Navbar scroll</a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="#">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Link 1</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#"
                        data-bs-toggle="dropdown">
                        Link 2
                    </a>

                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Link 2.1</a></li>
                        <li><a class="dropdown-item" href="#">Link 2.2</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Link 3</a>
                </li>

            </ul>

            <!-- FORM SEARCH -->
            <form class="d-flex">
                <input class="form-control me-2"
                    type="search"
                    placeholder="Nhập...">

                <button class="btn btn-outline-success"
                    type="submit">
                    Tìm
                </button>
            </form>

        </div>
    </div>
</nav>

<!-- KẾT THÚC HEADER -->

<main>
