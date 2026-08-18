<?php
// view-applications.php

include 'auth.php';
include 'config/db.php';

// FETCH APPLICATIONS
$sql = "SELECT applications.*, careers.job_title
FROM applications
LEFT JOIN careers
ON applications.job_id = careers.id

ORDER BY applications.applied_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Applications | Admin Panel</title>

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
    width:95%;
    max-width:1400px;
    margin:auto;
}

.page{
    padding:60px 0;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:40px;
    flex-wrap:wrap;
    gap:20px;
}

.title h1{
    font-size:42px;
    margin-bottom:10px;
}

.title p{
    color:#94a3b8;
}

.back-btn{
    padding:12px 22px;
    border-radius:50px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.back-btn:hover{
    background:#1d4ed8;
}

.table-wrapper{
    overflow-x:auto;
    background:#111827;
    border-radius:25px;
    padding:20px;
    border:1px solid rgba(255,255,255,0.05);
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1200px;
}

thead{
    background:#1f2937;
}

th{
    padding:18px;
    text-align:left;
    color:#60a5fa;
    font-size:15px;
}

td{
    padding:18px;
    border-bottom:1px solid rgba(255,255,255,0.05);
    color:#e5e7eb;
    vertical-align:top;
    line-height:1.7;
}

tr:hover{
    background:rgba(255,255,255,0.02);
}

.resume-btn{
    display:inline-block;
    padding:10px 18px;
    border-radius:50px;
    background:#16a34a;
    color:white;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
}

.resume-btn:hover{
    background:#15803d;
}

.no-data{
    text-align:center;
    padding:40px;
    color:#94a3b8;
    font-size:20px;
}

footer{
    padding:30px 0;
    text-align:center;
    color:#94a3b8;
    border-top:1px solid rgba(255,255,255,0.08);
    margin-top:50px;
}

</style>

</head>
<body>

<section class="page">

    <div class="container">

        <!-- TOP BAR -->

        <div class="top-bar">

            <div class="title">

                <h1>Applications</h1>

                <p>
                    View all submitted job applications and resumes
                </p>

            </div>

            <a href="admin.php" class="back-btn">
                ← Back to Dashboard
            </a>

        </div>

        <!-- TABLE -->

        <div class="table-wrapper">

            <?php if($result->num_rows > 0){ ?>

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Job Position</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Experience</th>
                        <th>Skills</th>
                        <th>LinkedIn</th>
                        <th>Portfolio</th>
                        <th>Cover Letter</th>
                        <th>Resume</th>
                        <th>Applied At</th>

                    </tr>

                </thead>

                <tbody>

                    <?php while($row = $result->fetch_assoc()){ ?>

                    <tr>

                        <td>
                            <?php echo $row['id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['job_title']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['full_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['email']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['phone']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['location']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['experience']); ?>
                        </td>

                        <td>
                            <?php echo nl2br(htmlspecialchars($row['skills'])); ?>
                        </td>

                        <td>

                            <?php if($row['linkedin'] != ""){ ?>

                                <a
                                    href="<?php echo htmlspecialchars($row['linkedin']); ?>"
                                    target="_blank"
                                    class="resume-btn"
                                >
                                    Open
                                </a>

                            <?php } ?>

                        </td>

                        <td>

                            <?php if($row['portfolio'] != ""){ ?>

                                <a
                                    href="<?php echo htmlspecialchars($row['portfolio']); ?>"
                                    target="_blank"
                                    class="resume-btn"
                                >
                                    Open
                                </a>

                            <?php } ?>

                        </td>

                        <td>
                            <?php echo nl2br(htmlspecialchars($row['cover_letter'])); ?>
                        </td>

                        <td>

                            <a
                                href="uploads/resumes/<?php echo $row['resume']; ?>"
                                target="_blank"
                                class="resume-btn"
                            >
                                View Resume
                            </a>

                        </td>

                        <td>
                            <?php echo $row['applied_at']; ?>
                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

            <?php }else{ ?>

                <div class="no-data">
                    No applications found.
                </div>

            <?php } ?>

        </div>

    </div>

</section>

<footer>

    © <?php echo date("Y"); ?> Azyntrex Tech Services Pvt Ltd

</footer>

</body>
</html>