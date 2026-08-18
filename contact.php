<?php
// contact.php
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Contact Us | Azyntrex Tech Services Pvt Ltd
</title>

<meta
name="description"
content="Contact Azyntrex Tech Services Pvt Ltd for AI solutions, enterprise software, cloud infrastructure, automation, and digital transformation services."
>

<!-- GOOGLE FONT -->

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<!-- FONT AWESOME -->

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
/>

<!-- NAVBAR CSS -->

<link
rel="stylesheet"
href="/assets/css/navbar.css">

<!-- FOOTER CSS -->

<link
rel="stylesheet"
href="/assets/css/footer.css">

<style>

/* =========================
   RESET
========================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f8fafc;
    color:#111827;
    overflow-x:hidden;
}

.container{
    width:90%;
    max-width:1300px;
    margin:auto;
}

/* =========================
   HERO
========================= */

.contact-hero{

    padding:180px 0 100px;

    text-align:center;

    position:relative;

    overflow:hidden;
}

.contact-hero::before{

    content:"";

    position:absolute;

    width:700px;
    height:700px;

    background:#2563eb;

    opacity:0.08;

    filter:blur(180px);

    border-radius:50%;

    top:-300px;
    right:-150px;

    z-index:-1;
}

/* BADGE */

.hero-badge{

    display:inline-block;

    padding:10px 18px;

    border-radius:50px;

    background:#dbeafe;

    color:#2563eb;

    font-size:14px;

    font-weight:700;

    margin-bottom:22px;

    letter-spacing:1px;
}

/* TITLE */

.contact-hero h1{

    font-size:72px;

    line-height:1.1;

    margin-bottom:25px;

    color:#0f172a;

    font-weight:800;
}

.contact-hero p{

    max-width:850px;

    margin:auto;

    color:#64748b;

    line-height:1.9;

    font-size:19px;
}

/* =========================
   CONTACT SECTION
========================= */

.contact-section{

    padding-bottom:120px;
}

/* WRAPPER */

.contact-wrapper{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:50px;
}

/* LEFT */

.contact-info-box{

    background:white;

    padding:45px;

    border-radius:35px;

    box-shadow:
    0 15px 40px rgba(0,0,0,0.05);

    border:1px solid rgba(0,0,0,0.05);
}

/* TITLE */

.contact-info-box h2{

    font-size:40px;

    margin-bottom:20px;

    color:#0f172a;
}

.contact-info-box p{

    color:#64748b;

    line-height:1.9;

    margin-bottom:35px;
}

/* ITEMS */

.contact-items{

    display:flex;

    flex-direction:column;

    gap:25px;
}

/* ITEM */

.contact-item{

    display:flex;

    align-items:flex-start;

    gap:18px;
}

/* ICON */

.contact-icon{

    width:65px;
    height:65px;

    border-radius:20px;

    background:#2563eb;

    color:white;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:24px;
}

/* TEXT */

.contact-text h4{

    font-size:22px;

    margin-bottom:8px;
}

.contact-text p{

    margin:0;

    color:#64748b;

    line-height:1.8;
}

/* =========================
   FORM
========================= */

.contact-form{

    background:white;

    padding:45px;

    border-radius:35px;

    box-shadow:
    0 15px 40px rgba(0,0,0,0.05);

    border:1px solid rgba(0,0,0,0.05);
}

/* GROUP */

.form-group{

    margin-bottom:25px;
}

/* LABEL */

.form-group label{

    display:block;

    margin-bottom:10px;

    font-weight:600;

    color:#0f172a;
}

/* INPUT */

.form-group input,
.form-group textarea{

    width:100%;

    padding:16px 18px;

    border-radius:18px;

    border:1px solid rgba(0,0,0,0.08);

    background:#f8fafc;

    outline:none;

    transition:0.3s;

    font-size:15px;
}

.form-group input:focus,
.form-group textarea:focus{

    border-color:#2563eb;

    background:white;
}

/* TEXTAREA */

.form-group textarea{

    resize:none;

    height:160px;
}

/* BUTTON */

.contact-form button{

    width:100%;

    padding:18px;

    border:none;

    border-radius:50px;

    background:#2563eb;

    color:white;

    font-size:16px;

    font-weight:600;

    cursor:pointer;

    transition:0.3s;

    display:flex;

    align-items:center;

    justify-content:center;

    gap:12px;
}

.contact-form button:hover{

    background:#1d4ed8;

    transform:translateY(-4px);
}

/* =========================
   MAP
========================= */

.map-section{

    padding-bottom:120px;
}

.map-box{

    border-radius:35px;

    overflow:hidden;

    box-shadow:
    0 15px 40px rgba(0,0,0,0.06);
}

.map-box iframe{

    width:100%;

    height:500px;

    border:none;
}

/* =========================
   MOBILE
========================= */

@media(max-width:1000px){

    .contact-wrapper{

        grid-template-columns:1fr;
    }

    .contact-hero{

        padding:160px 0 80px;
    }

    .contact-hero h1{

        font-size:52px;
    }
}

@media(max-width:768px){

    .contact-hero h1{

        font-size:40px;
    }

    .contact-hero p{

        font-size:16px;
    }

    .contact-info-box,
    .contact-form{

        padding:30px;
    }

    .contact-info-box h2{

        font-size:32px;
    }

    .map-box iframe{

        height:350px;
    }
}

</style>

</head>

<body>

<!-- NAVBAR -->

<?php include 'components/navbar.php'; ?>

<!-- HERO -->

<section class="contact-hero">

    <div class="container">

        <span class="hero-badge">

            CONTACT US

        </span>

        <h1>

            Let's Build Something
            Extraordinary Together

        </h1>

        <p>

            Partner with Azyntrex Tech Services Pvt Ltd
            to accelerate innovation through
            AI systems,
            cloud infrastructure,
            enterprise software,
            automation,
            and scalable digital transformation.

        </p>

    </div>

</section>

<!-- CONTACT -->

<section class="contact-section">

    <div class="container">

        <div class="contact-wrapper">

            <!-- LEFT -->

            <div class="contact-info-box">

                <h2>

                    Get In Touch

                </h2>

                <p>

                    Connect with our team for enterprise solutions,
                    digital transformation,
                    AI automation,
                    and scalable technology services.

                </p>

                <div class="contact-items">

                    <!-- ADDRESS -->

                    <div class="contact-item">

                        <div class="contact-icon">

                            <i class="fas fa-location-dot"></i>

                        </div>

                        <div class="contact-text">

                            <h4>Office Address</h4>

                            <p>

                                Office No 30,
                                Mahavir Varsha CHS,
                                Sector 6,
                                Ghansoli,
                                Navi Mumbai,
                                Maharashtra,
                                India 400701

                            </p>

                        </div>

                    </div>

                    <!-- PHONE -->

                    <div class="contact-item">

                        <div class="contact-icon">

                            <i class="fas fa-phone"></i>

                        </div>

                        <div class="contact-text">

                            <h4>Phone Number</h4>

                            <p>

                                +91 7718016966
                                <br>
                                +91 9028233934

                            </p>

                        </div>

                    </div>

                    <!-- EMAIL -->

                    <div class="contact-item">

                        <div class="contact-icon">

                            <i class="fas fa-envelope"></i>

                        </div>

                        <div class="contact-text">

                            <h4>Email Address</h4>

                            <p>

                                info@azyntrex.com

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="contact-form">

                <form action="contact-process.php" method="POST">

                    <!-- NAME -->

                    <div class="form-group">

                        <label>Full Name</label>

                        <input
                        type="text"
                        name="name"
                        placeholder="Enter your full name"
                        required>

                    </div>

                    <!-- EMAIL -->

                    <div class="form-group">

                        <label>Email Address</label>

                        <input
                        type="email"
                        name="email"
                        placeholder="Enter your email address"
                        required>

                    </div>

                    <!-- PHONE -->

                    <div class="form-group">

                        <label>Phone Number</label>

                        <input
                        type="text"
                        name="phone"
                        placeholder="Enter your phone number">

                    </div>

                    <!-- SUBJECT -->

                    <div class="form-group">

                        <label>Subject</label>

                        <input
                        type="text"
                        name="subject"
                        placeholder="Enter subject">

                    </div>

                    <!-- MESSAGE -->

                    <div class="form-group">

                        <label>Message</label>

                        <textarea
                        name="message"
                        placeholder="Tell us about your project..."
                        required></textarea>

                    </div>

                    <!-- BUTTON -->

                    <button type="submit">

                        Send Message

                        <i class="fas fa-arrow-right"></i>

                    </button>

                </form>

            </div>

        </div>

    </div>

</section>

<!-- MAP -->

<section class="map-section">

    <div class="container">

        <div class="map-box">

            <iframe
            src="https://maps.google.com/maps?q=Ghansoli%20Navi%20Mumbai&t=&z=13&ie=UTF8&iwloc=&output=embed"
            loading="lazy">
            </iframe>

        </div>

    </div>

</section>

<!-- FOOTER -->

<?php include 'components/footer.php'; ?>

<!-- NAVBAR JS -->

<script src="/assets/js/navbar.js"></script>

</body>

</html>