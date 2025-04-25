<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePage</title>
    <link rel="stylesheet" href="style/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <?php include_once "includes/header.php" ?>

    <div class="card text-bg-dark">
        <img src="photos/banner.jpg" class="card-img img-fluid" alt="...">
        <div class="card-img-overlay d-flex flex-column justify-content-center text-center align-items-center">
            <h2 class="card-title fw-bold h1">School Education to Inspire</h2>
            <h2 class="card-title fw-bold text-primary">Innovation And Growth</h2>
            <div class="mt-5">
                <div class="d-flex gap-3 flex-wrap justify-content-center">
                    <a href="https://wa.me/8092091302?text=muzammilhussain%20there!"
                        class="btn btn-outline-info fw-bold">Contact Now</a>
                    <a href="about.php" class="btn btn-outline-info fw-bold">About More</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row flex-wrap">
            <?php include_once "includes/carousel.php" ?>
            <div class="col-lg-6 text-center text-lg-start ">
                <h1 class="fw-bold text-primary">Welcome To <span class="text-dark">Our School</span></h1>
                <h2 class="fw-bold text-dark">Rikabjang <span class="text-primary">School</span> Balughat <span
                        class="text-primary">Purnia</span></h2>
                <p class="text-dark">Rikabjang School Balughat, Balughat, Purnea was founded in the year 1999 under
                    the visionary leadership of our Honourable Founder Director <span
                        class="text-primary fw-semibold">Dr Rajesh Khanna</span>. It is a co-educational, Hindi medium
                    school for classes 1 to 12, run by Rikabjang Education Trust.</p>
                <a href="#" class="btn btn-outline-info fw-bold">Read More</a>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row text-center g-3">
            <div class="col-md-3 col-sm-6">
                <a href="admission.php" class="btn btn-primary w-100 py-4 fw-bold fs-5">Open Admission</a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="resume.php" class="btn btn-warning w-100 py-4 fw-bold fs-5">Send Resume</a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="#" class="btn btn-info w-100 py-4 fw-bold fs-5">Programs</a>
            </div>

            <div class="col-md-3 col-sm-6">
                <a href="faculties.php" class="btn btn-danger w-100 py-4 fw-bold fs-5">Faculties</a>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row align-items-center">
            <div class="col-lg-3 text-center">
                <img src="photos/admin.jpg" class="img-fluid rounded shadow" alt="Director">
                <h5 class="mt-2 fw-bold">Dr Rajesh Khanna</h5>
                <p class="text-muted small">Director</p>
            </div>
            <div class="col-lg-9">
                <h4 class="fw-bold text-dark">Director's Message</h4>
                <p class="text-dark">Education empowers students to discover themselves and find answers. Our
                    institution is committed to fostering integrity, trust, and scientific temperament within the bonds
                    of humanism.</p>
                <a href="https://wa.me/8092091302?text=muzammilhussain%20there!"
                    class="btn btn-outline-info mt-3 fw-bold">Contact Now</a>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row g-3 text-center">
            <div class="col-md-4">
                <div class="card">
                    <img src="photos/labs.jpg" class="card-img-top" alt="Labs">
                    <div class="card-body">
                        <h4 class="fw-bold">Labs</h4>
                        <p class="fw-bold">Rikabjang School, Purnia</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="photos/school.webp" class="card-img-top" alt="School">
                    <div class="card-body">
                        <h4 class="fw-bold">School</h4>
                        <p class="fw-bold">Rikabjang School, Purnia</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="photos/carosel3.jpg" class="card-img-top" alt="Classroom">
                    <div class="card-body">
                        <h4 class="fw-bold">Classroom</h4>
                        <p class="fw-bold">Rikabjang School, Purnia</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once "includes/footer.php" ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>