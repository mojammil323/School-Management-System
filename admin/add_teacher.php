<?php include_once "../config/connect.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePage</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- SweetAlert2 Library -->
</head>

<body>
    <div class="navbar navbar-expand-lg bg-success">
        <div class="container">
            <div class="d-flex align-items-center">
                <img src="../photos/logos.png" class="navbar-brand" alt="" style="height: 70px; width: 70px;">
                <div class="d-flex flex-column">
                    <b class="text-white">Rikabjang School Purnia</b>
                    <p>Affiliated to BSEB, Patna (10+2) 854301</p>
                </div>
            </div>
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
                    <h2 class="fw-bold d-flex justify-content-center bg-info">Add Teacher List</h2>
                    <div class="row">
                        <div class="col-9 mx-auto mt-4">
                            <div class="card p-4">
                                <form action="" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="mt-2">
                                            <b>Teacher Name</b>
                                            <input type="text" name="tcher_name" class="form-control" required>
                                        </div>
                                        <div class="mt-2">
                                            <b>Teacher's Subject</b>
                                            <input type="text" name="tcher_subject" class="form-control" required>
                                        </div>
                                        <div class="mt-2">
                                            <b>Teacher's Contact</b>
                                            <input type="number" name="tcher_contact" class="form-control" required>
                                        </div>
                                        <div class="mt-2">
                                            <b>Teacher's Salary</b>
                                            <input type="number" name="tcher_sallery" class="form-control" required>
                                        </div>
                                        <div class="mt-2">
                                            <b>Teacher's Image</b>
                                            <input type="file" name="tcher_image" class="form-control" required>
                                        </div>
                                        <div class="mt-4 d-flex justify-content-center">
                                            <button class="btn btn-danger w-50 fw-bold" name="submit">Submit</button>
                                        </div>

                                        <?php
                                        if (isset($_POST['submit'])) {
                                            $tcher_name = $_POST['tcher_name'];
                                            $tcher_subject = $_POST['tcher_subject'];
                                            $tcher_contact = $_POST['tcher_contact'];
                                            $tcher_sallery = $_POST['tcher_sallery'];

                                            $tcher_image = $_FILES["tcher_image"]["name"];
                                            $temp_image = $_FILES["tcher_image"]["tmp_name"];

                                            move_uploaded_file($temp_image, "../photos/$tcher_image");

                                            $query = mysqli_query($connect, "INSERT INTO addteacher(tcher_name, tcher_subject, tcher_contact, tcher_sallery, tcher_image) 
                                                VALUES('$tcher_name', '$tcher_subject', '$tcher_contact', '$tcher_sallery', '$tcher_image')");

                                            if ($query) {
                                                echo "<script>
                                                    Swal.fire({
                                                        icon: 'success',
                                                        title: 'Success!',
                                                        text: 'Data Successfully Inserted',
                                                        
                                                       
                                                    });
                                                </script>";
                                            } else {
                                                echo "<script>
                                                    Swal.fire({
                                                        icon: 'error',
                                                        title: 'Oops...',
                                                        text: 'Something went wrong! Please try again.',
                                                    });
                                                </script>";
                                            }
                                        }
                                        ?>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>