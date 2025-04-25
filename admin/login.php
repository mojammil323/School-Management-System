<?php include_once "../config/connect.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edunet.com | LOGIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/main.css">
</head>

<body class="bg-light">

    <div class="container wrapper d-flex align-items-center justify-content-center">
        <div class="row w-100">
            <div class="col-lg-5 col-12">
                <div class="card ">
                    <form action="" method="post">
                        <div class="card-body px-5 py-3">
                            <h2 class="text-theme">Login Here</h2>
                            <hr>
                            <div class="row">
                                <div class="mb-3 col">
                                    <label for="" class="small text-muted">Email</label>
                                    <input type="email" name="email" placeholder="eg:-anil@gmail.com"
                                        class="form-control rounded-0">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label for="" class="small text-muted">Password</label>
                                    <input type="password" name="password" class="form-control rounded-0">
                                </div>
                            </div>
                            <div class="row">
                                <div class=" mt-3 col px-5">
                                    <input type="submit" value="Log in" name="login_account"
                                        class="btn btn-warning w-100">
                                </div>
                            </div>
                            <hr>
                        </div>
                        <?php
                        if (isset($_POST['login_account'])) {
                            $email = $_POST['email'];
                            $password = md5($_POST['password']); // Using md5 (Consider using password_hash in future)
                        
                            // Single query to check both email and password
                            $query = mysqli_query($connect, "SELECT * FROM login WHERE email='$email' AND password='$password'");
                            $count = mysqli_num_rows($query);

                            if ($count == 1) {
                                $row = mysqli_fetch_assoc($query);

                                session_start();
                                $_SESSION['email'] = $email; // Store eamil in session
                                header("Location: index.php");
                                exit();
                            } else {
                                echo "Invalid email or password!";
                            }
                        }
                        ?>

                    </form>
                </div>
            </div>

        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>