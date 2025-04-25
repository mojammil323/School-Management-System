<?php include_once "../config/connect.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePage</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style/main.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-success">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-white" href="#">
                <img src="../photos/logos.png" class="me-2" alt="Logo" style="height: 50px; width: 50px;">
                <div>
                    <b>Rikabjang School Purnia</b>
                    <p class="mb-0 small">Affiliated to BSEB, Patna (10+2) 854301</p>
                </div>
            </a>

            <!-- Navbar Toggler for Mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <form action="" method="get">
                    <div class="input-group">
                        <input type="search" name="search" placeholder="Find Student using roll and Name"
                            class="form-control">
                        <button type="submit" name="find" class="btn btn-danger">Search</button>
                    </div>
                </form>

                <a href="login.php" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>




    <div class="container">
        <div class="row">
            <div class="col-3">
                <?php include_once "../includes/adminsidebar.php" ?>
            </div>

            <div class="col-9">
                <div class=" container-fluid mt-4">
                    <h2 class="fw-bold  d-flex justify-content-center bg-info">Teachers Information</h2>
                    <div class="row">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Teachers Name</th>
                                    <th>Teachers Contact</th>
                                 
                                    <th>Teachers Salary</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Database Query
                                $query = mysqli_query($connect, "SELECT * FROM addteacher");

                                // Fetch Data in Loop
                                while ($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= $row['tcher_name'] ?></td>
                                        <td><?= $row['tcher_contact'] ?></td>
                                        <td><?= $row['tcher_sallery'] ?></td>
                                        <td>
                                            <a href="?del=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS (Optional for Navbar) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>