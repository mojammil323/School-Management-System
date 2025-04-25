<?php include_once "../config/connect.php" ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePage</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="navbar navbar-expand-lg bg-success">
        <div class="container">
            <div class="d-flex align-items-center ">
                <img src="../photos/logos.png" class="navbar-brand" alt="" style="height: 70px; width: 70px;">
                <div class="d-flex flex-column">
                    <b class="text-white">Rikabjang School Purnia</b>
                    <p>Affiliated to BSEB,Patna(10+2) 854301</p>

                </div>
            </div>
            <!-- Search method -->
            <form action="" method="get">
                <div class="input-group">
                    <input type="search" name="search" placeholder="Find Student using roll and Name"
                        class="form-control">
                    <button type="submit" name="find" class="btn btn-danger">Search</button>
                </div>
            </form>


            <div class="navbar-nav d-flex gap-2">
                <a href="login.php" class="btn btn-outline-info btn-dark">logout</a>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-3">
                <?php include_once "../includes/adminsidebar.php" ?>
            </div>

            <div class="col-9">
                <div class=" container-fluid mt-4">
                    <h2 class="fw-bold  d-flex justify-content-center bg-info">Approved Students by Admin</h2>
                    <div class="row">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Father's Name </th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>Address</th>
                                    <th>Gender</th>
                                    <th>Class</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Search Work here -->
                                <?php
                                if (isset($_GET['find']) && !empty($_GET['search'])) {
                                    $search = $_GET['search'];
                                    $query = mysqli_query($connect, "select * from records where name LIKE '%$search%'");

                                } else {
                                    $query = mysqli_query($connect, "SELECT * FROM records WHERE status = 1");

                                }

                                ?>

                                <?php
                                // $query = mysqli_query($connect, "SELECT * FROM records WHERE status = 1");
                                while ($row = mysqli_fetch_array($query)): ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= $row['name'] ?></td>
                                        <td><?= $row['father'] ?></td>
                                        <td><?= $row['email'] ?></td>
                                        <td><?= $row['phone'] ?></td>
                                        <td><?= $row['address'] ?></td>
                                        <td><?= $row['gender'] ?></td>
                                        <td><?= $row['class'] ?></td>
                                        <td>
                                            <a href="?del=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                                        </td>

                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</body>

</html>

<!-- Delete Work -->
<?php
if (isset($_GET['del'])) {
    $del = $_GET['del'];
    $query = mysqli_query($connect, "DELETE from records where id='$del'");
    if ($query) {
        echo "<script>window.location.href='approved.php'</script>";
    } else {
        echo "Error to Delete";
    }
}
