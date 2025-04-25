<?php include_once "config/connect.php" ?>

<?php include_once "includes/header.php" ?>

<body>
    <div class="container mt-3">
        <div class="card bg-warning text-center p-3">
            <h2 class="fw-bold">Send Your Resume</h2>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center mb-4 mb-lg-0">
                <img src="photos/employee.webp" alt="Employee" class="img-fluid rounded">
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm p-4">
                    <div class="card-body">
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="fw-bold">Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">Contact</label>
                                <input type="number" name="contact" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">Email Id</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">Message</label>
                                <textarea name="message" class="form-control" rows="4" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">Education</label>
                                <select name="education" class="form-select" required>
                                    <option value="">Select Education</option>
                                    <option value="12t">12th Pass</option>
                                    <option value="graduate">Graduate</option>
                                    <option value="cs expert">CS Expert</option>
                                    <option value="graduation">In Graduation</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">Gender</label>
                                <select name="gender" class="form-select" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>

                            <button class="btn btn-info w-100 fw-bold" name="send">Send</button>
                        </form>

                        <?php
                        if (isset($_POST['send'])) {
                            $name = $_POST['name'];
                            $contact = $_POST['contact'];
                            $email = $_POST['email'];
                            $message = $_POST['message'];
                            $education = $_POST['education'];
                            $gender = $_POST['gender'];

                            $image = $_FILES["image"]["name"];
                            $temp_image = $_FILES["image"]["tmp_name"];
                            move_uploaded_file($temp_image, "photos/$image");

                            $query = mysqli_query($connect, "INSERT INTO resume(name, contact, email, message, education, gender, image) VALUES('$name', '$contact', '$email', '$message', '$education', '$gender', '$image')");

                            if ($query) {
                                echo "<script>
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Congratulation',
                                        text: 'Send Your Request Successfully'
                                    });
                                </script>";
                            } else {
                                echo "<script>
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Oops...',
                                        text: 'Something went wrong! Please try again.'
                                    });
                                </script>";
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once "includes/footer.php" ?>
</body>
