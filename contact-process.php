<?php

include 'config/db.php';

/* =========================
   GET FORM DATA
========================= */

$name = trim($_POST['name']);

$email = trim($_POST['email']);

$phone = trim($_POST['phone']);

$subject = trim($_POST['subject']);

$message = trim($_POST['message']);

/* =========================
   VALIDATION
========================= */

if(
empty($name) ||
empty($email) ||
empty($message)
){

    die("Required fields missing.");

}

/* =========================
   INSERT INTO DATABASE
========================= */

$stmt = $conn->prepare("

INSERT INTO contact_leads
(
name,
email,
phone,
subject,
message
)

VALUES
(
?,
?,
?,
?,
?
)

");

$stmt->bind_param(

"sssss",

$name,
$email,
$phone,
$subject,
$message

);

$stmt->execute();

/* =========================
   ADMIN EMAIL
========================= */

$admin_email = "admin@azyntrex.com";

$admin_subject = "🚀 New Contact Inquiry Received";

/* EMAIL CONTENT */

$admin_message = "

<html>

<head>

<title>New Contact Inquiry</title>

</head>

<body
style='
font-family:Poppins,sans-serif;
background:#f8fafc;
padding:30px;
'>

<div
style='
max-width:700px;
margin:auto;
background:white;
padding:40px;
border-radius:20px;
'>

<h2
style='
color:#2563eb;
margin-bottom:25px;
'>

New Contact Lead

</h2>

<table
width='100%'
cellpadding='12'
style='
border-collapse:collapse;
'>

<tr>

<td><strong>Name</strong></td>

<td>$name</td>

</tr>

<tr>

<td><strong>Email</strong></td>

<td>$email</td>

</tr>

<tr>

<td><strong>Phone</strong></td>

<td>$phone</td>

</tr>

<tr>

<td><strong>Subject</strong></td>

<td>$subject</td>

</tr>

<tr>

<td><strong>Message</strong></td>

<td>$message</td>

</tr>

</table>

</div>

</body>

</html>

";

/* HEADERS */

$headers  = "MIME-Version: 1.0" . "\r\n";

$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

$headers .= "From: Azyntrex <noreply@azyntrex.com>" . "\r\n";

/* SEND ADMIN EMAIL */

mail(
$admin_email,
$admin_subject,
$admin_message,
$headers
);

/* =========================
   AUTO REPLY EMAIL
========================= */

$user_subject = "Thank You For Contacting Azyntrex";

/* USER MESSAGE */

$user_message = "

<html>

<head>

<title>Thank You</title>

</head>

<body
style='
font-family:Poppins,sans-serif;
background:#f8fafc;
padding:30px;
'>

<div
style='
max-width:700px;
margin:auto;
background:white;
padding:45px;
border-radius:20px;
'>

<img
src='https://azyntrex.com/logo.png'
style='height:70px;margin-bottom:25px;'
>

<h2
style='
color:#0f172a;
margin-bottom:25px;
'>

Thank You, $name

</h2>

<p
style='
line-height:1.9;
color:#475569;
font-size:16px;
'>

We have successfully received your inquiry.

Our team at
Azyntrex Tech Services Pvt Ltd
will review your message and connect with you shortly.

</p>

<div
style='
background:#f8fafc;
padding:20px;
border-radius:15px;
margin:30px 0;
'>

<strong>Submitted Subject:</strong>

<br><br>

$subject

</div>

<p
style='
line-height:1.9;
color:#475569;
font-size:16px;
'>

We appreciate your interest
in our enterprise technology services,
AI systems,
cloud infrastructure,
automation,
and digital transformation solutions.

</p>

<br>

<p>

Regards,
<br>

<strong>

Azyntrex Tech Services Pvt Ltd

</strong>

</p>

</div>

</body>

</html>

";

/* SEND USER EMAIL */

mail(
$email,
$user_subject,
$user_message,
$headers
);

/* =========================
   REDIRECT
========================= */

header(
"Location: thank-you.php"
);

exit();

?>