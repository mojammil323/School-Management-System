<?php include('config/connect.php'); ?>
<!DOCTYPE html>
<html>

<head>
    <title>Student Admission</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>


<body>
    <?php include_once "includes/header.php" ?>
    <div class="container-fluid   d-flex flex-column justify-content-center align-items-center bg-info"
        style="height:100px;">
        <h1 class="fw-bold "><u>Online Admission Form</u></h1>
    </div>



    <div class="card">
        <div class="card-body">
            <div class="col-6 mx-auto">
                <form method="POST" class="p-4 border rounded bg-light">
                    <div class="mb-3">
                        <label class="form-label">Name:</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email:</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone:</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="" class="fw-bold">Class</label>
                        <select name="class" class="form-select" id="" required>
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
                    <div class="mb-3">
                        <label class="form-label">Payment Method:</label>
                        <select name="payment_method" class="form-select">
                            <option value="online">Online</option>
                            <option value="cash">Cash</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-center">
                        <button type="submit" name="submit" class="btn btn-primary w-50 ">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


</body>
<?php include_once "includes/footer.php" ?>


<?php
// session_start();

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $class = $_POST['class'];
    $payment_method = $_POST['payment_method'];

    $sql = "INSERT INTO admission (name, email, phone, class, payment_method) VALUES ('$name', '$email', '$phone', '$class', '$payment_method')";
    if (mysqli_query($connect, $sql)) {
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['phone'] = $phone;
        $_SESSION['amount'] = 2599; // Example fee amount
        $_SESSION['class'] = $class;
        $_SESSION['payment_method'] = $payment_method;

        if ($payment_method == 'online') {
            // header("Location: payment_gateway.php");
            echo '<script>window.open("payment_gateway.php", "_self");</script>';

            exit();
        } else {
            echo '<script>window.open("admission_receipt.php", "_self");</script>';


            exit();
        }
    } else {
        echo "Error: ";
    }
}
?>

</html>