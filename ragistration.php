<?php include_once "config/connect.php" ?>

<?php include_once "includes/header.php" ?>

<?php include_once "includes/droupdown.php" ?>

<div class="container mt-4">
    <div class="col-md-6 mx-auto">
        <div class="card bg-danger text-white text-center p-3">
            <h2>Online Registration Form</h2>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 bg-info shadow">
                <form action="" method="post">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Student Name</label>
                            <input type="text" name="name" placeholder="Ex:- Jyoti Jumari" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Father's Name</label>
                            <input type="text" name="father" placeholder="Ex:- Mahesa Yadav" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Email Id</label>
                            <input type="email" name="email" placeholder="Ex:- Jyoti@gmail.com" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Phone No</label>
                            <input type="number" name="phone" placeholder="Ex:- 999999999" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Full Address</label>
                        <textarea class="form-control" name="address" rows="3" placeholder="Current Address" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Gender</label>
                            <select name="gender" class="form-select" required>
                                <option value="" disabled selected>Choose Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Class</label>
                            <select name="class" class="form-select" required>
                                <option value="I">I</option>
                                <option value="II">II</option>
                                <option value="III">III</option>
                                <option value="IV">IV</option>
                                <option value="V">V</option>
                                <option value="VI">VI</option>
                                <option value="VII">VII</option>
                                <option value="VIII">VIII</option>
                                <option value="IX">IX</option>
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>
                        </div>
                    </div>
                    <button name="submit" class="btn btn-danger w-100 fw-bold">Submit</button>
                </form>

                <?php
                if (isset($_POST['submit'])) {
                    $name = $_POST['name'];
                    $father = $_POST['father'];
                    $email = $_POST['email'];
                    $phone = $_POST['phone'];
                    $address = $_POST['address'];
                    $gender = $_POST['gender'];
                    $class = $_POST['class'];

                    $query = mysqli_query($connect, "INSERT INTO records(name,father,email,phone,address,gender,class) VALUES('$name','$father','$email','$phone','$address','$gender','$class')");
                    if ($query) {
                        $_SESSION['status'] = "Registered Successfully";
                        $_SESSION['status_code'] = "success";
                    } else {
                        echo "<div class='alert alert-danger'>Some error occurred. Please try again.</div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script src="js/sweetalert.js"></script>
<?php
if (isset($_SESSION['status']) && $_SESSION['status'] != '') {
    ?>
    <script>
        swal({
            title: "<?php echo $_SESSION['status'] ?>",
            icon: "<?php echo $_SESSION['status_code'] ?>",
            button: "Ok Done",
        });
    </script>
    <?php
    unset($_SESSION['status']);
}
?>

<?php include_once "includes/footer.php" ?>
