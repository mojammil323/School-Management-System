<?php include_once "config/connect.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculties</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <?php include_once "includes/header.php"; ?>

    <div class="card text-white">
        <img src="photos/blackoverlay.jpg" class="card-img" alt="">

        <div class="card-img-overlay">
            <div class="container">
                <div class="col-12">
                    <h2 class="mt-4 fw-bold d-flex justify-content-center h1">Faculties In The School Approved By Admin</h2>
                </div>

                <div class="d-flex">
                    <div class="col-4 mt-2">
                        <form action="" method="get" class="d-flex">
                            <input type="search" class="form-control-sm form-control opacity-25" name="search" placeholder="Enter teacher name">
                            <button type="submit" class="btn btn-danger" name="find">Search</button>
                        </form>
                    </div>
                </div>

                <table class="table table-bordered table-hover text-light bg-dark mt-3">
                    <thead>
                        <tr>
                            <th class="text-light bg-dark">Teacher's Name</th>
                            <th class="text-light bg-dark"> Teach Subject Teacher </th>
                            <th class="text-light bg-dark">Teacher Contact</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        if (isset($_GET['find']) && !empty($_GET['search'])) {
                            $search = $_GET['search']; 
                            $query = mysqli_query($connect, "SELECT * FROM addteacher WHERE tcher_name LIKE '%$search%'");
                        } else {
                            $query = mysqli_query($connect, "SELECT * FROM addteacher");
                        }
                        // $query = mysqli_query($connect, "SELECT * FROM addteacher");

                        while ($row = mysqli_fetch_array($query)) {
                        ?>
                            <tr>
                                <td><?= $row['tcher_name']; ?></td>
                                <td><?= $row['tcher_subject']; ?></td>
                                <td><?= $row['tcher_contact']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include_once "includes/footer.php"; ?>
</body>

</html>
