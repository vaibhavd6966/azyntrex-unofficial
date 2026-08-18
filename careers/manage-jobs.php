<?php

include 'auth.php';
include 'config/db.php';

// STATUS UPDATE

if(isset($_GET['action']) && isset($_GET['id'])){

    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if(
        $action == "Active" ||
        $action == "Inactive" ||
        $action == "Filled"
    ){

        $sql = "UPDATE careers SET status=? WHERE id=?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("si", $action, $id);

        $stmt->execute();
    }
}

// FETCH JOBS

$jobs = $conn->query(
    "SELECT * FROM careers ORDER BY created_at DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Jobs</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
    background:#0b1120;
    color:white;
    font-family:Poppins;
}

.container{
    width:95%;
    margin:auto;
    padding:50px 0;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#111827;
}

th,td{
    padding:18px;
    border-bottom:1px solid rgba(255,255,255,0.05);
}

th{
    background:#1f2937;
}

.btn{
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;
    color:white;
    font-size:14px;
    margin-right:5px;
}

.active{
    background:#16a34a;
}

.inactive{
    background:#dc2626;
}

.filled{
    background:#d97706;
}

.status{
    padding:6px 12px;
    border-radius:50px;
    font-size:13px;
    font-weight:600;
}

</style>

</head>
<body>

<div class="container">

<h1>Manage Jobs</h1>

<br>

<table>

<tr>

<th>ID</th>
<th>Job</th>
<th>Location</th>
<th>Type</th>
<th>Status</th>
<th>Actions</th>

</tr>

<?php while($row = $jobs->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['job_title']; ?></td>

<td><?php echo $row['location']; ?></td>

<td><?php echo $row['job_type']; ?></td>

<td>

<span class="status">

<?php echo $row['status']; ?>

</span>

</td>

<td>

<a
class="btn active"
href="?id=<?php echo $row['id']; ?>&action=Active"
>
Activate
</a>

<a
class="btn inactive"
href="?id=<?php echo $row['id']; ?>&action=Inactive"
>
Deactivate
</a>

<a
class="btn filled"
href="?id=<?php echo $row['id']; ?>&action=Filled"
>
Filled
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>