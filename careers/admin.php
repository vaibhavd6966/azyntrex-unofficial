<?php
// admin.php

include 'auth.php';
include 'config/db.php';

// TOTAL APPLICATIONS
$total_sql = "SELECT COUNT(*) AS total FROM applications";
$total_result = $conn->query($total_sql);
$total = $total_result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | Azyntrex</title>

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
    max-width:1200px;
    margin:auto;
}

.dashboard{
    padding:80px 0;
}

.title{
    text-align:center;
    margin-bottom:50px;
}

.title h1{
    font-size:52px;
    margin-bottom:10px;
}

.title p{
    color:#94a3b8;
}

.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
    margin-bottom:50px;
}

.stat-card{
    background:#111827;
    padding:35px;
    border-radius:25px;
    border:1px solid rgba(255,255,255,0.05);
}

.stat-card h2{
    font-size:48px;
    color:#60a5fa;
    margin-bottom:10px;
}

.stat-card p{
    color:#cbd5e1;
}

.options{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:35px;
}

.option-card{
    background:#111827;
    padding:40px;
    border-radius:25px;
    transition:0.4s;
    border:1px solid rgba(255,255,255,0.05);
}

.option-card:hover{
    transform:translateY(-10px);
    border-color:#2563eb;
}

.option-card h2{
    margin-bottom:15px;
    font-size:32px;
}

.option-card p{
    color:#94a3b8;
    line-height:1.8;
    margin-bottom:30px;
}

.btn{
    display:inline-block;
    padding:14px 25px;
    border-radius:50px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.btn:hover{
    background:#1d4ed8;
}

footer{
    padding:30px 0;
    text-align:center;
    color:#94a3b8;
    border-top:1px solid rgba(255,255,255,0.08);
}
.logout-btn{

    display:inline-block;

    padding:12px 20px;

    background:#dc2626;

    color:white;

    border-radius:50px;

    text-decoration:none;

    font-weight:600;
}
</style>

</head>
<body>
<a href="logout.php" class="logout-btn">
    Logout
</a>
<section class="dashboard">

    <div class="container">

        <div class="title">

            <h1>Admin Dashboard</h1>

            <p>
                Manage careers and applications for Azyntrex Tech Services Pvt Ltd
            </p>

        </div>

        <!-- STATS -->

        <div class="stats">

            <div class="stat-card">

                <h2><?php echo $total; ?></h2>

                <p>Total Applications</p>

            </div>

        </div>

        <!-- OPTIONS -->

        <div class="options">

            <!-- CREATE APPLICATION -->

            <div class="option-card">

                <h2>Create Application</h2>

                <p>
                    Add new career openings and job opportunities
                    for candidates.
                </p>

                <a href="create-career.php" class="btn">
                    Create Career
                </a>

            </div>

            <!-- VIEW APPLICATIONS -->

            <div class="option-card">

                <h2>View Applications</h2>

                <p>
                    View all candidate applications,
                    resumes, and submitted details.
                </p>

                <a href="view-applications.php" class="btn">
                    View Applications
                </a>

            </div>
            
            <div class="option-card">

    <h2>Manage Jobs</h2>

    <p>
        Activate, deactivate, or mark jobs as filled.
    </p>

    <a href="manage-jobs.php" class="btn">
        Manage Jobs
    </a>

</div>
<div class="option-card">

    <h2>Create Admin</h2>

    <p>
        Add new administrators securely
        for recruitment management.
    </p>

    <a href="create-admin.php" class="btn">

        Create Admin

    </a>

</div>
        </div>

    </div>

</section>

<footer>

    © <?php echo date("Y"); ?> Azyntrex Tech Services Pvt Ltd

</footer>

</body>
</html>