<?php
include_once "../config/connect.php";

// Prevent unauthorized access
// if (!isset($_SESSION['name'])) {
//     echo "Invalid access!";
//     exit();
// }

// Fetch student records from the database
// $query = mysqli_query($connect, "SELECT * FROM admission");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePage</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="navbar navbar-expand-lg bg-success">
        <div class="container">
            <div class="d-flex align-items-center ">
                <img src="../photos/logos.png" class="navbar-brand" alt="" style="height: 70px; width: 70px;">
                <div class="d-flex flex-column">
                    <b class="text-white">Rikabjang School Purnia</b>
                    <p>Affiliated to BSEB, Patna (10+2) 854301</p>
                </div>
            </div>

            <!-- Search Method -->
            <form action="" method="get">
                <div class="input-group">
                    <input type="search" name="search" placeholder="Find Student using roll and Name"
                        class="form-control">
                    <button type="submit" name="find" class="btn btn-danger">Search</button>
                </div>
            </form>


            <div class="navbar-nav d-flex gap-2">
                <a href="login.php" class="btn btn-outline-info btn-dark">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-3">
                <?php include_once "../includes/adminsidebar.php"; ?>
            </div>
            <div class="col-9">
                <div class="container-fluid mt-4">
                    <h2 class="fw-bold d-flex justify-content-center bg-info">Online Admission List</h2>
                    <div class="row">

                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Student Name</th>
                                    <th>Student Email</th>
                                    <th>Student Contact</th>
                                    <th>Student Class</th>
                                    <th>Payment Method</th>

                                </tr>
                            </thead>
                            <tbody>
                                <!-- search Work -->
                                <?php
                                if (isset($_GET['find']) && !empty($_GET['search'])) {
                                    $search = $_GET['search'];
                                    $query = mysqli_query($connect, "select * from admission where name LIKE '%$search%'");

                                } else {
                                    $query = mysqli_query($connect, "SELECT * FROM admission");

                                }


                                ?>
                                <?php
                                // $query = mysqli_query($connect, "SELECT * FROM admission");
                                while ($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><?php echo $row['phone']; ?></td>
                                        <td><?php echo $row['class']; ?></td>
                                        <td><?php echo $row['payment_method']; ?></td>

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
</body>

</html>

<!-- Delete Work -->