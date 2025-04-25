<?php include_once "../config/connect.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Resumes</title>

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

    <div class="container mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 mb-3">
                <?php include_once "../includes/adminsidebar.php"; ?>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <div class="container-fluid mt-4">
                    <h2 class="fw-bold text-center bg-info p-2">New Teachers Resume</h2>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Contact</th>
                                    <th>Email</th>
                                    <th>Message</th>
                                    <th>Education</th>
                                    <th>Gender</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Search Work Here -->
                                <?php
                                if (isset($_GET['find']) && !empty($_GET['search'])) {
                                    $search = $_GET['search'];
                                    $query = mysqli_query($connect, "SELECT * FROM resume WHERE name LIKE '%$search%'");
                                } else {
                                    $query = mysqli_query($connect, "SELECT * FROM resume");
                                }

                                while ($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?= $row['id']; ?></td>
                                        <td><?= $row['name']; ?></td>
                                        <td><?= $row['contact']; ?></td>
                                        <td><?= $row['email']; ?></td>
                                        <td><?= $row['message']; ?></td>
                                        <td><?= $row['education']; ?></td>
                                        <td><?= $row['gender']; ?></td>
                                        <td>
                                            <img src="../photos/<?= $row['image']; ?>" alt="Image" class="img-fluid"
                                                style="width: 50px; height: 50px;">
                                        </td>
                                        <td>
                                            <a href='?del=<?= $row['id']; ?>' class="btn btn-danger btn-sm">Remove</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<!-- Delete Work -->
<?php
if (isset($_GET['del'])) {
    $del = $_GET['del'];
    $query = mysqli_query($connect, "DELETE FROM resume WHERE id='$del'");
    if ($query) {
        echo "<script>window.location.href='resumeinadmin.php';</script>";
    } else {
        echo "<script>alert('Error deleting record');</script>";
    }
}
?>