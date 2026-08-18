<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// create-career.php

include 'auth.php';
include 'config/db.php';

$message = "";

/*
|--------------------------------------------------------------------------
| FORM SUBMIT
|--------------------------------------------------------------------------
*/

if(isset($_POST['submit'])){

    $job_title = trim($_POST['job_title']);

    $location = trim($_POST['location']);

    $job_type = trim($_POST['job_type']);

    $salary = trim($_POST['salary']);

    $description = trim($_POST['description']);

    $status = trim($_POST['status']);

    /*
    |--------------------------------------------------------------------------
    | INSERT QUERY
    |--------------------------------------------------------------------------
    */

    $sql = "INSERT INTO careers
    (
        job_title,
        location,
        job_type,
        salary,
        description,
        status
    )

    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    /*
    |--------------------------------------------------------------------------
    | FIXED BIND PARAM
    |--------------------------------------------------------------------------
    */

    $stmt->bind_param(
        "ssssss",
        $job_title,
        $location,
        $job_type,
        $salary,
        $description,
        $status
    );

    /*
    |--------------------------------------------------------------------------
    | EXECUTE
    |--------------------------------------------------------------------------
    */

    if($stmt->execute()){

        $message = "Career created successfully!";

    }else{

        $message = "Error: " . $stmt->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Career | Admin Panel</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#0b1120;
    color:white;
}

/* CONTAINER */

.container{
    width:90%;
    max-width:900px;
    margin:auto;
}

/* SECTION */

.form-section{
    padding:80px 0;
}

/* FORM */

.form-box{
    background:#111827;
    padding:45px;
    border-radius:25px;
    border:1px solid rgba(255,255,255,0.05);
}

/* TITLE */

h1{
    text-align:center;
    margin-bottom:15px;
    font-size:46px;
}

.subtitle{
    text-align:center;
    color:#94a3b8;
    margin-bottom:40px;
}

/* MESSAGE */

.success{
    background:#16a34a;
    padding:15px;
    border-radius:12px;
    margin-bottom:25px;
    text-align:center;
}

.error{
    background:#dc2626;
    padding:15px;
    border-radius:12px;
    margin-bottom:25px;
    text-align:center;
}

/* FORM GROUP */

.form-group{
    margin-bottom:25px;
}

label{
    display:block;
    margin-bottom:10px;
    color:#cbd5e1;
    font-size:15px;
}

/* INPUTS */

input,
select,
textarea{

    width:100%;

    padding:15px;

    border:none;

    border-radius:12px;

    background:#1f2937;

    color:white;

    outline:none;

    font-size:15px;
}

textarea{
    min-height:180px;
    resize:none;
}

/* BUTTON */

.submit-btn{

    width:100%;

    padding:16px;

    border:none;

    border-radius:50px;

    background:#2563eb;

    color:white;

    font-size:18px;

    font-weight:600;

    cursor:pointer;

    transition:0.3s;
}

.submit-btn:hover{

    background:#1d4ed8;
}

/* BACK BUTTON */

.back-btn{

    display:inline-block;

    margin-bottom:30px;

    color:#60a5fa;

    text-decoration:none;
}

/* FOOTER */

footer{

    padding:30px 0;

    text-align:center;

    color:#94a3b8;

    border-top:1px solid rgba(255,255,255,0.08);
}

/* MOBILE */

@media(max-width:768px){

    h1{
        font-size:38px;
    }

    .form-box{
        padding:30px;
    }
}

</style>

</head>

<body>

<section class="form-section">

    <div class="container">

        <!-- BACK -->

        <a href="admin.php" class="back-btn">

            ← Back to Dashboard

        </a>

        <!-- FORM BOX -->

        <div class="form-box">

            <h1>Create Career</h1>

            <div class="subtitle">

                Add new career openings for
                Azyntrex Tech Services Pvt Ltd

            </div>

            <!-- MESSAGE -->

            <?php if($message != ""){ ?>

                <div class="success">

                    <?php echo $message; ?>

                </div>

            <?php } ?>

            <!-- FORM -->

            <form method="POST">

                <!-- JOB TITLE -->

                <div class="form-group">

                    <label>Job Title</label>

                    <input
                    type="text"
                    name="job_title"
                    placeholder="Example: Frontend Developer"
                    required>

                </div>

                <!-- LOCATION -->

                <div class="form-group">

                    <label>Location</label>

                    <input
                    type="text"
                    name="location"
                    placeholder="Example: Mumbai / Remote"
                    required>

                </div>

                <!-- JOB TYPE -->

                <div class="form-group">

                    <label>Job Type</label>

                    <select name="job_type" required>

                        <option value="">
                            Select Job Type
                        </option>

                        <option value="Full Time">
                            Full Time
                        </option>

                        <option value="Part Time">
                            Part Time
                        </option>

                        <option value="Internship">
                            Internship
                        </option>

                        <option value="Remote">
                            Remote
                        </option>

                        <option value="Hybrid">
                            Hybrid
                        </option>

                    </select>

                </div>

                <!-- SALARY -->

                <div class="form-group">

                    <label>Salary Package</label>

                    <input
                    type="text"
                    name="salary"
                    placeholder="Example: ₹6 LPA - ₹10 LPA">

                </div>

                <!-- DESCRIPTION -->

                <div class="form-group">

                    <label>Job Description</label>

                    <textarea
                    name="description"
                    placeholder="Write complete job description, responsibilities, skills, etc."
                    required></textarea>

                </div>

                <!-- STATUS -->

                <div class="form-group">

                    <label>Job Status</label>

                    <select name="status" required>

                        <option value="Active">
                            Active
                        </option>

                        <option value="Inactive">
                            Inactive
                        </option>

                        <option value="Filled">
                            Filled
                        </option>

                    </select>

                </div>

                <!-- SUBMIT -->

                <button
                type="submit"
                name="submit"
                class="submit-btn">

                    Create Career

                </button>

            </form>

        </div>

    </div>

</section>

<footer>

    © <?php echo date("Y"); ?>
    Azyntrex Tech Services Pvt Ltd

</footer>

</body>
</html>