<?php

include 'config/db.php';



// FILTER BY TYPE
/*
|--------------------------------------------------------------------------
| SQL QUERY
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| SQL QUERY
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| FILTERS
|--------------------------------------------------------------------------
*/

$search = isset($_GET['search'])
? trim($_GET['search'])
: '';

$type_filter = isset($_GET['type'])
? trim($_GET['type'])
: '';

$status_filter = isset($_GET['status'])
? trim($_GET['status'])
: '';

$location_filter = isset($_GET['location'])
? trim($_GET['location'])
: '';

/*
|--------------------------------------------------------------------------
| SQL QUERY
|--------------------------------------------------------------------------
*/

$sql = "SELECT * FROM careers WHERE 1=1";

$params = [];

$types = "";

/* SEARCH */

if(!empty($search)){

    $sql .= "

    AND (

        job_title LIKE ?

        OR description LIKE ?

        OR location LIKE ?

        OR job_type LIKE ?

        OR salary LIKE ?

    )

    ";

    $searchTerm = "%" . $search . "%";

    for($i = 0; $i < 5; $i++){

        $params[] = $searchTerm;

        $types .= "s";
    }
}

/* LOCATION */

if(!empty($location_filter)){

    $sql .= " AND location LIKE ?";

    $params[] = "%" . $location_filter . "%";

    $types .= "s";
}

/* TYPE */

if(!empty($type_filter)){

    $sql .= " AND job_type = ?";

    $params[] = $type_filter;

    $types .= "s";
}

/* STATUS */

if(!empty($status_filter)){

    $sql .= " AND status = ?";

    $params[] = $status_filter;

    $types .= "s";
}

/* ORDER */

$sql .= " ORDER BY created_at DESC";

/*
|--------------------------------------------------------------------------
| PREPARE
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare($sql);

/*
|--------------------------------------------------------------------------
| BIND PARAMS
|--------------------------------------------------------------------------
*/

if(!empty($params)){

    $stmt->bind_param(
        $types,
        ...$params
    );
}

/*
|--------------------------------------------------------------------------
| EXECUTE
|--------------------------------------------------------------------------
*/

$stmt->execute();

$result = $stmt->get_result();




?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Careers | Azyntrex Tech Services Pvt Ltd</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/footer.css">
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
    max-width:1200px;
    margin:auto;
}

/* HERO */

.hero{
    padding:120px 0 80px;

    text-align:center;

    background:
    radial-gradient(circle at top right,#1e3a8a 0%,transparent 30%),
    radial-gradient(circle at bottom left,#2563eb 0%,transparent 30%),
    #0b1120;
}

.hero h1{
    font-size:60px;
    margin-bottom:20px;
}

.hero p{
    color:#cbd5e1;
    max-width:700px;
    margin:auto;
    line-height:1.8;
}

/* JOBS SECTION */

.jobs-section{
    padding:80px 0;
}

/* FILTERS */

.filters{
    margin-bottom:50px;
}

.filter-box{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    background:#111827;
    padding:25px;
    border-radius:20px;
}

.filter-box input,
.filter-box select,
.filter-box button{

    padding:14px 18px;

    border:none;

    border-radius:12px;

    background:#1f2937;

    color:white;

    min-width:220px;

    outline:none;
}

.filter-box input{

    padding:14px 18px;

    border:none;

    border-radius:12px;

    background:#1f2937;

    color:white;

    min-width:220px;

    outline:none;
}

.filter-box input::placeholder{

    color:#94a3b8;
}
.filter-box button{

    background:#2563eb;

    cursor:pointer;

    font-weight:600;

    transition:0.3s;
}

.filter-box button:hover{

    background:#1d4ed8;
}

/* JOB GRID */

.jobs-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(320px,1fr));

    gap:30px;
}

/* CARD */

.job-card{

    background:#111827;

    border-radius:22px;

    padding:30px;

    border:1px solid rgba(255,255,255,0.05);

    transition:0.4s;
}

.job-card:hover{

    transform:translateY(-10px);

    border-color:#2563eb;
}

/* STATUS */

.job-status{

    display:inline-block;

    padding:8px 16px;

    border-radius:50px;

    margin-bottom:18px;

    font-size:13px;

    font-weight:600;
}

.active-status{

    background:#16a34a;
}

.inactive-status{

    background:#dc2626;
}

.filled-status{

    background:#d97706;
}

/* TEXT */

.job-title{

    font-size:28px;

    margin-bottom:18px;
}

.job-info{

    color:#94a3b8;

    margin-bottom:12px;
}

.job-desc{

    margin:25px 0;

    line-height:1.8;

    color:#cbd5e1;
}

/* BUTTON */

.apply-btn{

    display:inline-block;

    padding:14px 25px;

    border:none;

    border-radius:50px;

    text-decoration:none;

    background:#2563eb;

    color:white;

    font-weight:600;

    transition:0.3s;
}

.apply-btn:hover{

    background:#1d4ed8;
}

.closed-btn{

    background:#374151;

    cursor:not-allowed;
}

/* EMPTY */

.no-jobs{

    text-align:center;

    color:#94a3b8;

    font-size:22px;
}

/* FOOTER */

footer{

    padding:30px 0;

    text-align:center;

    border-top:1px solid rgba(255,255,255,0.08);

    color:#94a3b8;
}

/* MOBILE */

@media(max-width:768px){

    .hero h1{

        font-size:42px;
    }

    .filter-box{

        flex-direction:column;
    }

    .filter-box select,
    .filter-box button{

        width:100%;
    }
}



.no-jobs{

    text-align:center;

    padding:80px 20px;

    background:#111827;

    border-radius:24px;

    border:1px solid rgba(255,255,255,0.05);
}

.no-jobs h2{

    font-size:36px;

    margin-bottom:15px;

    color:white;
}

.no-jobs p{

    color:#94a3b8;

    font-size:17px;
}

</style>

</head>

<body>

<!-- HERO -->

<section class="hero">

    <div class="container">

        <h1>Join Our Team</h1>

        <p>
            Build the future with Azyntrex Tech Services Pvt Ltd.
            Explore opportunities in AI, cloud engineering,
            software development, and enterprise innovation.
        </p>

    </div>

</section>

<!-- JOBS -->

<section class="jobs-section">

    <div class="container">

        <!-- FILTERS -->

<form method="GET">

    
        <div class="filter-box">

    <!-- SEARCH -->

    
<input
type="text"
name="search"
placeholder="Search jobs..."
value="<?php echo htmlspecialchars($search); ?>"
>

    <!-- LOCATION -->

    <input
    type="text"
    name="location"
    placeholder="Search Location"
    value="<?php echo htmlspecialchars($location_filter); ?>">

    <!-- JOB TYPE -->

    <select name="type">

        <option value="">
            All Job Types
        </option>

        <option value="Full Time"
        <?php if($type_filter == 'Full Time') echo 'selected'; ?>>
            Full Time
        </option>

        <option value="Part Time"
        <?php if($type_filter == 'Part Time') echo 'selected'; ?>>
            Part Time
        </option>

        <option value="Internship"
        <?php if($type_filter == 'Internship') echo 'selected'; ?>>
            Internship
        </option>

        <option value="Remote"
        <?php if($type_filter == 'Remote') echo 'selected'; ?>>
            Remote
        </option>

        <option value="Hybrid"
        <?php if($type_filter == 'Hybrid') echo 'selected'; ?>>
            Hybrid
        </option>

    </select>

    <!-- STATUS -->

    <select name="status">

        <option value="">
            All Status
        </option>

        <option value="Active"
        <?php if($status_filter == 'Active') echo 'selected'; ?>>
            Active
        </option>

        <option value="Inactive"
        <?php if($status_filter == 'Inactive') echo 'selected'; ?>>
            Inactive
        </option>

        <option value="Filled"
        <?php if($status_filter == 'Filled') echo 'selected'; ?>>
            Filled
        </option>

    </select>

    <!-- BUTTON -->

    <button type="submit">

        Search Jobs

    </button>

</div>
</form>
        <!-- JOBS GRID -->

        <div class="jobs-grid">

            <?php if($result->num_rows > 0){ ?>

                <?php while($row = $result->fetch_assoc()){ ?>

                    <div class="job-card">

                        <!-- STATUS -->

                        <div class="job-status

                        <?php

                        if($row['status'] == 'Active'){
                            echo 'active-status';
                        }

                        elseif($row['status'] == 'Inactive'){
                            echo 'inactive-status';
                        }

                        else{
                            echo 'filled-status';
                        }

                        ?>
                        ">

                            <?php echo $row['status']; ?>

                        </div>

                        <!-- TITLE -->

                        <h2 class="job-title">

                            <?php echo htmlspecialchars($row['job_title']); ?>

                        </h2>

                        <!-- INFO -->

                        <p class="job-info">

                            📍
                            <?php echo htmlspecialchars($row['location']); ?>

                        </p>

                        <p class="job-info">

                            💼
                            <?php echo htmlspecialchars($row['job_type']); ?>

                        </p>

                        <p class="job-info">

                            💰
                            <?php echo htmlspecialchars($row['salary']); ?>

                        </p>

                        <!-- DESCRIPTION -->

                        <div class="job-desc">

                            <?php echo nl2br(
                                htmlspecialchars($row['description'])
                            ); ?>

                        </div>

                        <!-- BUTTON -->

                        <?php if($row['status'] == 'Active'){ ?>

                            <a
                            href="apply.php?id=<?php echo $row['id']; ?>"
                            class="apply-btn">

                                Apply Now

                            </a>

                        <?php } else { ?>

                            <button
                            class="apply-btn closed-btn"
                            disabled>

                                Position Closed

                            </button>

                        <?php } ?>

                    </div>

                <?php } ?>

            <?php } else { ?>

            
<div class="no-jobs">

    <h2>

        No Matching Jobs Found

    </h2>

    <p>

        Try searching with different keywords,
        locations,
        or filters.

    </p>

</div>

            <?php } ?>

        </div>

    </div>

</section>

<?php include 'components/footer.php'; ?>

</body>
</html>

<?php

$conn->close();

?>