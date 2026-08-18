<?php
// about.php
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
About Us | Azyntrex Tech Services Pvt Ltd
</title>

<meta
name="description"
content="Learn about Azyntrex Tech Services Pvt Ltd, our mission, incorporation details, directors, and enterprise technology vision."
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

<!-- NAVBAR -->

<link
rel="stylesheet"
href="/assets/css/navbar.css">

<!-- FOOTER -->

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

.about-hero{

    padding:180px 0 100px;

    text-align:center;

    position:relative;

    overflow:hidden;
}

.about-hero::before{

    content:"";

    position:absolute;

    width:700px;
    height:700px;

    background:#2563eb;

    opacity:0.08;

    filter:blur(180px);

    border-radius:50%;

    top:-250px;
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

.about-hero h1{

    font-size:72px;

    line-height:1.1;

    margin-bottom:25px;

    color:#0f172a;

    font-weight:800;
}

.about-hero p{

    max-width:900px;

    margin:auto;

    color:#64748b;

    line-height:1.9;

    font-size:19px;
}

/* =========================
   SECTIONS
========================= */

.section{

    padding:120px 0;
}

/* TITLE */

.section-title{

    text-align:center;

    margin-bottom:70px;
}

.section-title h2{

    font-size:56px;

    margin-bottom:20px;

    color:#0f172a;

    font-weight:800;
}

.section-title p{

    max-width:850px;

    margin:auto;

    color:#64748b;

    line-height:1.9;

    font-size:18px;
}

/* =========================
   COMPANY PROFILE
========================= */

.profile-grid{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:40px;
}

.profile-card{

    background:white;

    padding:45px;

    border-radius:35px;

    box-shadow:
    0 15px 40px rgba(0,0,0,0.05);

    border:1px solid rgba(0,0,0,0.05);
}

.profile-card h3{

    font-size:30px;

    margin-bottom:22px;

    color:#0f172a;
}

.profile-card p{

    color:#64748b;

    line-height:1.9;

    font-size:16px;
}

/* =========================
   LEGAL INFO
========================= */

.legal-box{

    background:white;

    padding:50px;

    border-radius:35px;

    box-shadow:
    0 15px 40px rgba(0,0,0,0.05);

    border:1px solid rgba(0,0,0,0.05);
}

.legal-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(280px,1fr));

    gap:25px;
}

.legal-item{

    background:#f8fafc;

    padding:28px;

    border-radius:24px;

    border:1px solid rgba(0,0,0,0.05);
}

.legal-item h4{

    margin-bottom:12px;

    color:#2563eb;

    font-size:18px;
}

.legal-item p{

    color:#475569;

    line-height:1.8;
}


/* =========================
   DIRECTOR SECTION
========================= */

.director-section{

    padding:120px 0;

    background:#ffffff;
}

/* ALT */

.alt-director{

    background:#f8fafc;
}

/* WRAPPER */

.director-wrapper{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:70px;

    align-items:center;
}

/* REVERSE */

.reverse{

    direction:rtl;
}

.reverse .director-content{

    direction:ltr;
}

/* IMAGE */

.director-image{

    position:relative;
}

.director-image img{

    width:100%;

    border-radius:35px;

    object-fit:cover;

    box-shadow:
    0 20px 50px rgba(0,0,0,0.08);
}

/* CONTENT */

.director-badge{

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

.director-content h2{

    font-size:58px;

    margin-bottom:25px;

    color:#0f172a;

    font-weight:800;
}

/* TEXT */

.director-content p{

    color:#64748b;

    line-height:1.9;

    font-size:17px;

    margin-bottom:25px;
}

/* HIGHLIGHTS */

.director-highlights{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(220px,1fr));

    gap:18px;

    margin-top:35px;
}

/* ITEM */

.highlight{

    background:#f8fafc;

    padding:18px 20px;

    border-radius:18px;

    border:1px solid rgba(0,0,0,0.05);

    font-size:15px;

    font-weight:600;

    color:#334155;

    transition:0.3s;
}

.highlight:hover{

    background:#2563eb;

    color:white;

    transform:translateY(-4px);
}

/* MOBILE */

@media(max-width:1000px){

    .director-wrapper{

        grid-template-columns:1fr;
    }

    .reverse{

        direction:ltr;
    }

    .director-content h2{

        font-size:42px;
    }
}

@media(max-width:768px){

    .director-section{

        padding:90px 0;
    }

    .director-content h2{

        font-size:34px;
    }

    .director-content p{

        font-size:16px;
    }
}
</style>

</head>

<body>

<!-- NAVBAR -->

<?php include 'components/navbar.php'; ?>

<!-- HERO -->

<section class="about-hero">

    <div class="container">

        <span class="hero-badge">

            ABOUT OUR COMPANY

        </span>

        <h1>

            Engineering Digital Innovation
            For The Future

        </h1>

        <p>

            Azyntrex Tech Services Pvt Ltd is an enterprise
            technology company focused on delivering
            AI-powered systems,
            scalable digital platforms,
            cloud infrastructure,
            automation,
            and business transformation solutions
            for modern enterprises and startups.

        </p>

    </div>

</section>

<!-- COMPANY PROFILE -->

<section class="section">

    <div class="container">

        <div class="section-title">

            <h2>Company Profile</h2>

            <p>

                Building intelligent technology ecosystems
                focused on innovation,
                scalability,
                automation,
                and enterprise digital transformation.

            </p>

        </div>

        <div class="profile-grid">

            <!-- CARD -->

            <div class="profile-card">

                <h3>

                    Our Vision

                </h3>

                <p>

                    To become a globally recognized
                    enterprise technology company
                    delivering innovative AI systems,
                    intelligent automation,
                    scalable digital ecosystems,
                    and transformative cloud solutions
                    that empower businesses worldwide.

                </p>

            </div>

            <!-- CARD -->

            <div class="profile-card">

                <h3>

                    Our Mission

                </h3>

                <p>

                    Our mission is to engineer
                    enterprise-grade digital platforms
                    that simplify operations,
                    enhance efficiency,
                    automate workflows,
                    and accelerate growth through
                    innovation-driven technology solutions.

                </p>

            </div>

        </div>

    </div>

</section>

<!-- LEGAL DETAILS -->

<section class="section">

    <div class="container">

        <div class="section-title">

            <h2>Company Legal Information</h2>

            <p>

                Official corporate and incorporation details
                of Azyntrex Tech Services Pvt Ltd.

            </p>

        </div>

        <div class="legal-box">

            <div class="legal-grid">

                <!-- ITEM -->

                <div class="legal-item">

                    <h4>

                        Company Name

                    </h4>

                    <p>

                        Azyntrex Tech Services Private Limited

                    </p>

                </div>

                <!-- ITEM -->

                <div class="legal-item">

                    <h4>

                        Company Type

                    </h4>

                    <p>

                        Private Limited Company

                    </p>

                </div>

                <!-- ITEM -->

                <div class="legal-item">

                    <h4>

                        CIN Number

                    </h4>

                    <p>

                        U62099MH2026PTCXXXXXX

                    </p>

                </div>

                <!-- ITEM -->

                <div class="legal-item">

                    <h4>

                        Incorporation Date

                    </h4>

                    <p>

                        2026

                    </p>

                </div>

                <!-- ITEM -->

                <div class="legal-item">

                    <h4>

                        Registered Office

                    </h4>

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

                <!-- ITEM -->

                <div class="legal-item">

                    <h4>

                        Nature of Business

                    </h4>

                    <p>

                        Information Technology Services,
                        Software Development,
                        AI Solutions,
                        Cloud Infrastructure,
                        Automation,
                        Digital Transformation

                    </p>

                </div>

                <!-- ITEM -->

                <div class="legal-item">

                    <h4>

                        Corporate Objective

                    </h4>

                    <p>

                        To provide enterprise-grade
                        software systems,
                        cloud solutions,
                        AI-powered applications,
                        automation platforms,
                        analytics,
                        and digital transformation services.

                    </p>

                </div>

                <!-- ITEM -->

                <div class="legal-item">

                    <h4>

                        Official Website

                    </h4>

                    <p>

                        www.azyntrex.com

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- DIRECTORS -->

<section class="section">

    <div class="container">

        <div class="section-title">

            <h2>Leadership Team</h2>

            <p>

                Meet the leadership driving
                innovation,
                enterprise transformation,
                and technology excellence at Azyntrex.

            </p>

        </div>

    </div>

</section>


<!-- =========================
     DIRECTOR 1
========================= -->

<section class="director-section">

    <div class="container">

        <div class="director-wrapper">

            <!-- IMAGE -->

            <div class="director-image">

                <img
                src="images/director1.png"
                alt="Vaibhav Devkar">

            </div>

            <!-- CONTENT -->

            <div class="director-content">

                <span class="director-badge">

                    FOUNDER & MANAGING DIRECTOR

                </span>

                <h2>

                    Vaibhav Devkar

                </h2>

                <p>

                    Vaibhav Devkar is the visionary leader,
                    execution strategist,
                    and driving force behind
                    Azyntrex Tech Services Pvt Ltd.

                    As the founder of the organization,
                    he leads the company with a future-driven approach
                    focused on innovation,
                    enterprise transformation,
                    intelligent automation,
                    and scalable technology ecosystems.

                </p>

                <p>

                    He actively drives
                    product architecture,
                    enterprise operations,
                    cloud infrastructure planning,
                    AI implementation,
                    and execution strategies
                    that power the growth of the organization.

                    His leadership combines
                    technical expertise,
                    rapid execution,
                    innovation,
                    and operational excellence
                    to build modern digital solutions
                    for startups and enterprises.

                </p>

                <!-- DETAILS -->

                <div class="director-highlights">

                    <div class="highlight">

                        Enterprise Technology Leadership

                    </div>

                    <div class="highlight">

                        AI & Automation Strategy

                    </div>

                    <div class="highlight">

                        Product Engineering & Execution

                    </div>

                    <div class="highlight">

                        Cloud Infrastructure Planning

                    </div>

                    <div class="highlight">

                        Digital Transformation Vision

                    </div>

                    <div class="highlight">

                        Team Leadership & Scaling

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================
     DIRECTOR 2
========================= -->

<section class="director-section alt-director">

    <div class="container">

        <div class="director-wrapper reverse">

            <!-- CONTENT -->

            <div class="director-content">

                <span class="director-badge">

                    DIRECTOR — LEGAL & COMPLIANCE

                </span>

                <h2>

                    Pravin Gaikwad

                </h2>

                <p>

                    Pravin Gaikwad oversees
                    legal operations,
                    regulatory management,
                    governance frameworks,
                    and statutory compliance
                    for Azyntrex Tech Services Pvt Ltd.

                </p>

                <p>

                    He plays a critical role
                    in ensuring organizational transparency,
                    operational compliance,
                    documentation governance,
                    and adherence to corporate regulations
                    aligned with modern enterprise standards.

                </p>

                <!-- DETAILS -->

                <div class="director-highlights">

                    <div class="highlight">

                        Corporate Legal Compliance

                    </div>

                    <div class="highlight">

                        ROC Filings & Governance

                    </div>

                    <div class="highlight">

                        Regulatory Documentation

                    </div>

                    <div class="highlight">

                        Statutory Compliance Management

                    </div>

                    <div class="highlight">

                        Operational Governance

                    </div>

                    <div class="highlight">

                        Corporate Policy Oversight

                    </div>

                </div>

            </div>

            <!-- IMAGE -->

            <div class="director-image">

                <img
                src="images/director2.jpg"
                alt="Pravin Gaikwad">

            </div>

        </div>

    </div>

</section>
<!-- FOOTER -->

<?php include 'components/footer.php'; ?>

<!-- NAVBAR JS -->

<script src="/assets/js/navbar.js"></script>

</body>

</html>