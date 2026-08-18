<?php

session_start();

include 'config/db.php';

$message = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);

    $password = trim($_POST['password']);

    // CHECK USER

    $sql = "SELECT * FROM admins WHERE username=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $username);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $admin = $result->fetch_assoc();

        // VERIFY PASSWORD

        if(password_verify($password, $admin['password'])){

            $_SESSION['admin_logged_in'] = true;

            $_SESSION['admin_id'] = $admin['id'];

            $_SESSION['admin_username'] = $admin['username'];

            header("Location: admin.php");
            exit;

        }else{

            $message = "Invalid Password!";
        }

    }else{

        $message = "Admin not found!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login-box{

    width:100%;
    max-width:420px;

    background:#111827;

    padding:40px;

    border-radius:25px;
}

h1{
    text-align:center;
    margin-bottom:10px;
}

p{
    text-align:center;
    color:#94a3b8;
    margin-bottom:30px;
}

input{

    width:100%;

    padding:15px;

    margin-bottom:20px;

    border:none;

    border-radius:12px;

    background:#1f2937;

    color:white;

    outline:none;
}

button{

    width:100%;

    padding:15px;

    border:none;

    border-radius:50px;

    background:#2563eb;

    color:white;

    font-weight:600;

    cursor:pointer;
}

.error{

    background:#dc2626;

    padding:12px;

    border-radius:12px;

    margin-bottom:20px;

    text-align:center;
}

</style>

</head>
<body>

<div class="login-box">

    <h1>Admin Login</h1>

    <p>
        Azyntrex Recruitment Dashboard
    </p>

    <?php if($message != ""){ ?>

        <div class="error">

            <?php echo $message; ?>

        </div>

    <?php } ?>

    <form method="POST">

        <input
        type="text"
        name="username"
        placeholder="Username"
        required>

        <input
        type="password"
        name="password"
        placeholder="Password"
        required>

        <button type="submit" name="login">

            Login

        </button>

    </form>

</div>

</body>
</html>