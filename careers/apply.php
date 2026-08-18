<?php
// apply.php

include 'config/db.php';

$message = "";

// GET JOB ID
$job_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// FETCH JOB DETAILS
$job_sql = "SELECT * FROM careers WHERE id = ?";
$stmt = $conn->prepare($job_sql);
$stmt->bind_param("i", $job_id);
$stmt->execute();

$job_result = $stmt->get_result();

if($job_result->num_rows == 0){
    die("Invalid Job ID");
}

$job = $job_result->fetch_assoc();

// FORM SUBMIT
if(isset($_POST['submit'])){

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $location = trim($_POST['location']);
    $experience = trim($_POST['experience']);
    $skills = trim($_POST['skills']);
    $linkedin = trim($_POST['linkedin']);
    $portfolio = trim($_POST['portfolio']);
    $cover_letter = trim($_POST['cover_letter']);

    // RESUME UPLOAD
    $resume_name = $_FILES['resume']['name'];
    $resume_tmp = $_FILES['resume']['tmp_name'];

    $resume_folder = "uploads/resumes/";

    // CREATE UNIQUE FILE NAME
    $resume_file = time() . "_" . basename($resume_name);

    move_uploaded_file($resume_tmp, $resume_folder . $resume_file);

    // INSERT INTO DATABASE
    $insert = "INSERT INTO applications
    (
        job_id,
        full_name,
        email,
        phone,
        location,
        experience,
        skills,
        linkedin,
        portfolio,
        cover_letter,
        resume
    )

    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($insert);

    $stmt->bind_param(
        "issssssssss",
        $job_id,
        $full_name,
        $email,
        $phone,
        $location,
        $experience,
        $skills,
        $linkedin,
        $portfolio,
        $cover_letter,
        $resume_file
    );

    if($stmt->execute()){
        $message = "Application submitted successfully!";
    }else{
        $message = "Something went wrong.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Apply Now | Azyntrex</title>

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

.container{
    width:90%;
    max-width:900px;
    margin:auto;
}

.form-section{
    padding:80px 0;
}

.form-box{
    background:#111827;
    padding:40px;
    border-radius:25px;
}

h1{
    text-align:center;
    margin-bottom:15px;
    font-size:42px;
}

.job-name{
    text-align:center;
    color:#60a5fa;
    margin-bottom:40px;
}

.success{
    background:#16a34a;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

.form-group{
    margin-bottom:25px;
}

label{
    display:block;
    margin-bottom:10px;
    color:#cbd5e1;
}

input,
textarea{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:#1f2937;
    color:white;
    outline:none;
}

textarea{
    min-height:140px;
    resize:none;
}

input[type="file"]{
    padding:12px;
}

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


.job-details{
    background:#1f2937;
    padding:30px;
    border-radius:18px;
    margin-bottom:40px;
}

.job-details h2{
    color:#60a5fa;
    margin-bottom:20px;
    font-size:32px;
}

.job-meta{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:15px;
    margin-bottom:30px;
}

.job-meta p{
    background:#111827;
    padding:15px;
    border-radius:10px;
    color:#e5e7eb;
}

.job-description{
    margin-top:25px;
}

.job-description h3{
    color:#60a5fa;
    margin-bottom:12px;
}

.job-description p{
    color:#d1d5db;
    line-height:1.8;
}
</style>

</head>
<body>

<section class="form-section">

    <div class="container">

        <div class="form-box">

            <h1>Apply Now</h1>

            <div class="job-details">

    <h2><?php echo htmlspecialchars($job['job_title']); ?></h2>

    <div class="job-meta">
        <p><strong>📍 Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>

        <p><strong>💼 Job Type:</strong> <?php echo htmlspecialchars($job['job_type']); ?></p>

        <p><strong>💰 Salary:</strong> <?php echo htmlspecialchars($job['salary']); ?></p>

        <p><strong>📌 Status:</strong> <?php echo htmlspecialchars($job['status']); ?></p>

        <?php if(!empty($job['experience'])){ ?>
        <p><strong>🧑‍💻 Experience:</strong> <?php echo htmlspecialchars($job['experience']); ?></p>
        <?php } ?>

        <?php if(!empty($job['vacancies'])){ ?>
        <p><strong>👥 Vacancies:</strong> <?php echo htmlspecialchars($job['vacancies']); ?></p>
        <?php } ?>

        <?php if(!empty($job['department'])){ ?>
        <p><strong>🏢 Department:</strong> <?php echo htmlspecialchars($job['department']); ?></p>
        <?php } ?>

    </div>

    <div class="job-description">
        <h3>Job Description</h3>

        <p>
            <?php echo nl2br(htmlspecialchars($job['description'])); ?>
        </p>
    </div>

    <?php if(!empty($job['requirements'])){ ?>
    <div class="job-description">
        <h3>Requirements</h3>

        <p>
            <?php echo nl2br(htmlspecialchars($job['requirements'])); ?>
        </p>
    </div>
    <?php } ?>

    <?php if(!empty($job['responsibilities'])){ ?>
    <div class="job-description">
        <h3>Responsibilities</h3>

        <p>
            <?php echo nl2br(htmlspecialchars($job['responsibilities'])); ?>
        </p>
    </div>
    <?php } ?>

</div>

            <?php if($message != ""){ ?>
                <div class="success">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" required>
                </div>

                <div class="form-group">
                    <label>Current Location</label>
                    <input type="text" name="location" required>
                </div>

                <div class="form-group">
                    <label>Experience</label>
                    <input type="text" name="experience" placeholder="Example: 3 Years">
                </div>

                <div class="form-group">
                    <label>Skills</label>
                    <textarea name="skills"></textarea>
                </div>

                <div class="form-group">
                    <label>LinkedIn Profile</label>
                    <input type="url" name="linkedin">
                </div>

                <div class="form-group">
                    <label>Portfolio / Github</label>
                    <input type="url" name="portfolio">
                </div>

                <div class="form-group">
                    <label>Cover Letter</label>
                    <textarea name="cover_letter"></textarea>
                </div>

                <div class="form-group">
                    <label>Upload Resume</label>
                    <input type="file" name="resume" required>
                </div>

                <button type="submit" name="submit" class="submit-btn">
                    Submit Application
                </button>

            </form>

        </div>

    </div>

</section>
<?php include 'components/footer.php'; ?>
</body>
</html>