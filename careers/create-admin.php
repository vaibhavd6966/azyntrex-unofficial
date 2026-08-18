<?php

include 'auth.php';

include 'config/db.php';

$message = "";

/*
|--------------------------------------------------------------------------
| CREATE ADMIN
|--------------------------------------------------------------------------
*/

if(isset($_POST['create_admin'])){

    $username = trim($_POST['username']);

    $email = trim($_POST['email']);

    $password = trim($_POST['password']);

    /*
    |--------------------------------------------------------------------------
    | CHECK EXISTING USER
    |--------------------------------------------------------------------------
    */

    $check_sql = "
    SELECT * FROM admins
    WHERE username=? OR email=?
    ";

    $check_stmt = $conn->prepare($check_sql);

    $check_stmt->bind_param(
        "ss",
        $username,
        $email
    );

    $check_stmt->execute();

    $check_result = $check_stmt->get_result();

    if($check_result->num_rows > 0){

        $message = "Admin already exists!";

    }else{

        /*
        |--------------------------------------------------------------------------
        | HASH PASSWORD
        |--------------------------------------------------------------------------
        */

        $hashed_password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        /*
        |--------------------------------------------------------------------------
        | INSERT ADMIN
        |--------------------------------------------------------------------------
        */

        $sql = "
        INSERT INTO admins
        (
            username,
            email,
            password
        )

        VALUES (?, ?, ?)
        ";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sss",
            $username,
            $email,
            $hashed_password
        );

        if($stmt->execute()){

            $message = "Admin created successfully!";

        }else{

            $message = "Something went wrong.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins;
}

body{
    background:#0b1120;
    color:white;
}

.container{
    width:90%;
    max-width:700px;
    margin:auto;
}

.section{
    padding:80px 0;
}

.form-box{

    background:#111827;

    padding:40px;

    border-radius:25px;
}

h1{
    text-align:center;
    margin-bottom:10px;
}

.subtitle{
    text-align:center;
    color:#94a3b8;
    margin-bottom:35px;
}

.message{

    background:#2563eb;

    padding:14px;

    border-radius:12px;

    margin-bottom:25px;

    text-align:center;
}

.form-group{
    margin-bottom:25px;
}

label{
    display:block;
    margin-bottom:10px;
    color:#cbd5e1;
}

input{

    width:100%;

    padding:15px;

    border:none;

    border-radius:12px;

    background:#1f2937;

    color:white;

    outline:none;
}

button{

    width:100%;

    padding:16px;

    border:none;

    border-radius:50px;

    background:#2563eb;

    color:white;

    font-size:17px;

    font-weight:600;

    cursor:pointer;
}

.back-btn{

    display:inline-block;

    margin-bottom:30px;

    color:#60a5fa;

    text-decoration:none;
}

</style>

</head>

<body>

<section class="section">

    <div class="container">

        <a href="admin.php" class="back-btn">

            ← Back to Dashboard

        </a>

        <div class="form-box">

            <h1>Create Admin</h1>

            <div class="subtitle">

                Securely add new administrators

            </div>

            <?php if($message != ""){ ?>

                <div class="message">

                    <?php echo $message; ?>

                </div>

            <?php } ?>

            <form method="POST">

                <!-- USERNAME -->

                <div class="form-group">

                    <label>Username</label>

                    <input
                    type="text"
                    name="username"
                    required>

                </div>

                <!-- EMAIL -->

                <div class="form-group">

                    <label>Email</label>

                    <input
                    type="email"
                    name="email"
                    required>

                </div>

                <!-- PASSWORD -->

                <div class="form-group">

                    <label>Password</label>

                    <input
                    type="password"
                    name="password"
                    required>

                </div>

                <!-- SUBMIT -->

                <button
                type="submit"
                name="create_admin">

                    Create Admin

                </button>

            </form>

        </div>

    </div>

</section>

</body>
</html>