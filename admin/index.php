<?php
include_once "../config/connect.php";

if (!isset($_SESSION["email"])) {
    echo "hii";
    header("Location: login.php");
    exit(); // Redirect के बाद स्क्रिप्ट रोकने के लिए exit() ज़रूरी है
}




?>

<!-- approved Work -->
<?php
if (isset($_GET['status'])) {
    $roll = $_GET['status'];
    $update = mysqli_query($connect, "UPDATE records SET status = 1 WHERE id = '$id'");

    if ($update) {
        header("location:index.php");
    } else {
        echo "Error to aproved";
    }
}

?>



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
                <a href="logout.php" class="btn btn-outline-info btn-dark">logout</a>
            </div>
        </div>
    </div>

    <div class="container d-flex ">
        <div class="row">
            <div class="col-3">
                <?php include_once "../includes/adminsidebar.php" ?>
            </div>

            <div class="col-9">
                <div class=" container-fluid mt-4">
                    <h2 class="fw-bold  d-flex justify-content-center bg-info"> Registered Students List</h2>
                    <div class="row">


                        <thead class="card-body">
                            <!-- approve work  -->
                            <?php
                            if (isset($_GET['status'])) {
                                // echo "<div class='alert alert-danger'>hiii</div>";
                                $id = $_GET['status'];
                                $update = mysqli_query($connect, "UPDATE records SET status = 1 WHERE id = '$id'");

                                if ($update) {
                                    header("location:index.php");
                                } else {
                                    echo "Error to aproved";
                                }
                            }

                            ?>
                            <!-- Delete Work Here -->
                            <?php
                            if (isset($_GET['roll'])) {
                                $roll = $_GET['roll'];
                                $query = mysqli_query($connect, "DELETE from records where id='$roll'");
                                if ($query) {
                                    header("location:index.php");
                                } else {
                                    echo "Error to Delete";
                                }
                            }


                            ?>


                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>

                                        <th>ID</th>
                                        <th>Student Name</th>
                                        <th>Father's Name</th>
                                        <th>Email Id</th>
                                        <th>Contact</th>
                                        <th>Address</th>
                                        <th>Gender</th>
                                        <th>Class</th>
                                        <th>Acion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- search work Here -->
                                    <?php
                                    if (isset($_GET['find'])) {
                                        $search = $_GET['search'];
                                        $query = mysqli_query($connect, "select * from records where name LIKE '%$search%'");
                                    } else {
                                        $query = mysqli_query($connect, "select * from records where status= 0");

                                    }
                                    ?>
                                    <?php
                                    // $query = mysqli_query($connect, "select * from records");
                                    while ($row = mysqli_fetch_array($query)) {
                                        ?>
                                        <tr>

                                            <td><?= $row['id']; ?></td>
                                            <td><?= $row['name']; ?></td>
                                            <td><?= $row['father']; ?></td>
                                            <td><?= $row['email']; ?></td>
                                            <td><?= $row['phone']; ?></td>
                                            <td><?= $row['address']; ?></td>
                                            <td><?= $row['gender']; ?></td>
                                            <td><?= $row['class']; ?></td>
                                            <td class="d-flex p-1 gap-1">
                                                <a href='?roll=<?= $row['id']; ?>' class='btn btn-danger fw-bold'> <i
                                                        class="bi bi-trash-fill"></i> </a>

                                                <a href="?status=<?= $row['id'] ?>" class="btn btn-success btn-sm"><i
                                                        class="bi bi-check-lg"></i></a>

                                            </td>

                                        </tr>

                                    <?php } ?>
                                </tbody>

                            </table>
                        </thead>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>


    </div>

</body>

</html>