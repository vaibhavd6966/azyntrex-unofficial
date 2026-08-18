<?php
// index.php
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Azyntrex Tech Services Pvt Ltd</title>

<meta
name="description"
content="Azyntrex Tech Services Pvt Ltd provides AI systems, cloud infrastructure, enterprise software, automation, and digital transformation services."
>

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet"
>

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
/>

<link rel="stylesheet" href="/assets/css/navbar.css">
<link rel="stylesheet" href="/assets/css/footer.css">

<link rel="stylesheet" href="/assets/css/contact.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#ffffff;
    color:#111827;
    overflow-x:hidden;
}

.container{
    width:90%;
    max-width:1300px;
    margin:auto;
}

/* HERO */

.hero{

    min-height:100vh;

    display:flex;

    align-items:center;

    padding-top:130px;

    position:relative;
}

.hero::before{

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

.hero-grid{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:80px;

    align-items:center;
}

.badge{

    display:inline-block;

    padding:10px 18px;

    background:#dbeafe;

    color:#2563eb;

    border-radius:50px;

    font-size:14px;

    font-weight:600;

    margin-bottom:25px;
}

.hero h1{

    font-size:72px;

    line-height:1.08;

    margin-bottom:25px;

    color:#0f172a;
}

.hero h1 span{

    color:#2563eb;
}

.hero p{

    color:#475569;

    line-height:1.9;

    font-size:18px;

    margin-bottom:40px;
}

.hero-btns{

    display:flex;

    gap:20px;

    flex-wrap:wrap;
}

.btn{

    display:inline-flex;

    align-items:center;

    gap:12px;

    padding:16px 28px;

    border-radius:50px;

    text-decoration:none;

    font-weight:600;

    transition:0.3s;
}

.btn-primary{

    background:#2563eb;

    color:white;
}

.btn-primary:hover{

    background:#1d4ed8;

    transform:translateY(-4px);
}

.btn-outline{

    border:1px solid rgba(0,0,0,0.08);

    color:#111827;
}

.btn-outline:hover{

    background:#111827;

    color:white;
}

.hero-image img{

    width:100%;

    border-radius:30px;

    box-shadow:
    0 20px 60px rgba(0,0,0,0.12);
}

/* STATS */

.stats{

    padding:100px 0;
}

.stats-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(250px,1fr));

    gap:30px;
}

.stat-card{

    background:#f8fafc;

    padding:40px;

    border-radius:24px;

    text-align:center;

    border:1px solid rgba(0,0,0,0.05);
}

.stat-card h2{

    font-size:52px;

    color:#2563eb;

    margin-bottom:10px;
}

.stat-card p{

    color:#64748b;
}

/* SERVICES */

.services{

    padding:100px 0;
}

.section-title{

    text-align:center;

    margin-bottom:70px;
}

.section-title h2{

    font-size:48px;

    margin-bottom:15px;
}

.section-title p{

    color:#64748b;

    max-width:700px;

    margin:auto;

    line-height:1.8;
}

.services-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(280px,1fr));

    gap:30px;
}

.service-card{

    background:white;

    padding:35px;

    border-radius:28px;

    border:1px solid rgba(0,0,0,0.05);

    box-shadow:
    0 10px 30px rgba(0,0,0,0.04);

    transition:0.4s;
}

.service-card:hover{

    transform:translateY(-10px);
}

.icon{

    width:70px;
    height:70px;

    border-radius:20px;

    background:#dbeafe;

    color:#2563eb;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:28px;

    margin-bottom:25px;
}

.service-card h3{

    margin-bottom:15px;

    font-size:24px;
}

.service-card p{

    color:#64748b;

    line-height:1.8;
}

/* PROCESS */

.process{

    padding:100px 0;

    background:#f8fafc;
}

.process-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(250px,1fr));

    gap:30px;
}

.process-card{

    background:white;

    padding:35px;

    border-radius:24px;
}

.process-number{

    width:60px;
    height:60px;

    border-radius:50%;

    background:#2563eb;

    color:white;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:22px;

    font-weight:700;

    margin-bottom:25px;
}

/* CTA */

.cta{

    padding:120px 0;
}

.cta-box{

    background:
    linear-gradient(
    135deg,
    #2563eb,
    #1d4ed8
    );

    padding:70px;

    border-radius:40px;

    text-align:center;

    color:white;
}

.cta-box h2{

    font-size:52px;

    margin-bottom:20px;
}

.cta-box p{

    max-width:700px;

    margin:auto auto 35px;

    line-height:1.9;

    color:#dbeafe;
}

/* FOOTER */

footer{

    padding:35px 0;

    text-align:center;

    border-top:1px solid rgba(0,0,0,0.05);

    color:#64748b;
}

/* MOBILE */

@media(max-width:1000px){

    .hero-grid{

        grid-template-columns:1fr;
    }

    .hero{

        text-align:center;
    }

    .hero-btns{

        justify-content:center;
    }

    .hero h1{

        font-size:52px;
    }
}

@media(max-width:768px){

    .hero h1{

        font-size:42px;
    }

    .section-title h2{

        font-size:36px;
    }

    .cta-box{

        padding:50px 30px;
    }

    .cta-box h2{

        font-size:38px;
    }
}


/* =========================
   PARTNERS SECTION
========================= */

.partners{

    padding:120px 0;

    background:#f8fafc;
}

/* TITLE */

.section-title{

    text-align:center;

    margin-bottom:70px;
}

.section-title h2{

    font-size:58px;

    line-height:1.15;

    max-width:1100px;

    margin:auto auto 25px;

    color:#0f172a;

    font-weight:800;
}

.section-title p{

    color:#64748b;

    font-size:20px;

    max-width:850px;

    margin:auto;

    line-height:1.8;
}

/* GRID */

.partners-grid{

    background:white;

    border-radius:40px;

    padding:40px;

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(220px,1fr));

    gap:25px;

    border:1px solid rgba(0,0,0,0.05);

    box-shadow:
    0 20px 60px rgba(0,0,0,0.05);
}

/* CARD */

.partner-card{

    background:#f8fafc;

    border:1px solid rgba(0,0,0,0.06);

    border-radius:24px;

    padding:40px 30px;

    display:flex;

    flex-direction:column;

    align-items:center;

    justify-content:center;

    text-align:center;

    transition:0.4s;

    min-height:190px;
}

.partner-card:hover{

    transform:translateY(-8px);

    background:white;

    box-shadow:
    0 20px 40px rgba(0,0,0,0.06);
}

/* IMAGE */

.partner-card img{

    height:55px;

    max-width:150px;

    object-fit:contain;

    margin-bottom:25px;
}

/* TEXT */

.partner-card h3{

    font-size:18px;

    letter-spacing:1px;

    color:#374151;

    font-weight:700;
}

/* MOBILE */

@media(max-width:768px){

    .section-title h2{

        font-size:38px;
    }

    .section-title p{

        font-size:16px;
    }

    .partners-grid{

        padding:25px;
    }

    .partner-card{

        min-height:170px;
    }
}



/* =========================
   INDUSTRIES SECTION
========================= */

.industries{

    padding:120px 0;

    background:#ffffff;
}

/* TITLE */

.section-title{

    text-align:center;

    margin-bottom:70px;
}

.section-title h2{

    font-size:58px;

    line-height:1.15;

    color:#0f172a;

    margin-bottom:20px;

    font-weight:800;
}

.section-title p{

    max-width:850px;

    margin:auto;

    color:#64748b;

    line-height:1.9;

    font-size:20px;
}

/* GRID */

.industries-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(320px,1fr));

    gap:28px;
}

/* BIG CARDS */

.industry-card{

    min-height:360px;

    border-radius:30px;

    overflow:hidden;

    padding:35px;

    display:flex;

    flex-direction:column;

    justify-content:flex-end;

    background-size:cover;

    background-position:center;

    position:relative;

    transition:0.4s;

    color:white;

    box-shadow:
    0 20px 50px rgba(0,0,0,0.08);
}

.industry-card:hover{

    transform:translateY(-10px);
}

/* TAG */

.industry-tag{

    display:inline-block;

    width:max-content;

    padding:10px 18px;

    border-radius:50px;

    background:rgba(255,255,255,0.18);

    backdrop-filter:blur(10px);

    margin-bottom:25px;

    font-size:13px;

    font-weight:700;

    letter-spacing:1px;
}

/* TITLE */

.industry-card h3{

    font-size:38px;

    margin-bottom:18px;

    line-height:1.2;
}

/* TEXT */

.industry-card p{

    font-size:18px;

    line-height:1.8;

    color:#f1f5f9;
}

/* MINI INDUSTRIES */

.industry-mini{

    background:#f8fafc;

    border:1px solid rgba(0,0,0,0.05);

    padding:28px;

    border-radius:22px;

    text-align:center;

    font-size:18px;

    font-weight:600;

    color:#334155;

    transition:0.3s;
}

.industry-mini:hover{

    background:#2563eb;

    color:white;

    transform:translateY(-5px);
}

/* MOBILE */

@media(max-width:768px){

    .section-title h2{

        font-size:38px;
    }

    .section-title p{

        font-size:16px;
    }

    .industry-card{

        min-height:320px;
    }

    .industry-card h3{

        font-size:30px;
    }

    .industry-card p{

        font-size:16px;
    }
}



/* =========================
   SERVICES SECTION
========================= */

.services{

    padding:120px 0;

    background:#f8fafc;
}

/* TITLE */

.section-title{

    text-align:center;

    margin-bottom:70px;
}

/* BADGE */

.section-badge{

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

.section-title h2{

    font-size:58px;

    margin-bottom:20px;

    color:#0f172a;

    font-weight:800;
}

/* TEXT */

.section-title p{

    max-width:850px;

    margin:auto;

    color:#64748b;

    line-height:1.9;

    font-size:19px;
}

/* GRID */

.services-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(320px,1fr));

    gap:30px;
}

/* CARD */

.service-card{

    background:white;

    padding:40px;

    border-radius:30px;

    transition:0.4s;

    border:1px solid rgba(0,0,0,0.05);

    box-shadow:
    0 10px 40px rgba(0,0,0,0.05);
}

.service-card:hover{

    transform:translateY(-10px);

    box-shadow:
    0 20px 50px rgba(0,0,0,0.08);
}

/* ICON */

.service-icon{

    width:75px;
    height:75px;

    border-radius:22px;

    background:#dbeafe;

    color:#2563eb;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:30px;

    margin-bottom:28px;
}

/* HEADING */

.service-card h3{

    font-size:28px;

    margin-bottom:18px;

    color:#0f172a;
}

/* TEXT */

.service-card p{

    color:#64748b;

    line-height:1.9;

    font-size:16px;
}

/* BUTTON */

.services-btn{

    text-align:center;

    margin-top:60px;
}

.services-btn a{

    display:inline-flex;

    align-items:center;

    gap:12px;

    padding:18px 32px;

    border-radius:50px;

    background:#2563eb;

    color:white;

    text-decoration:none;

    font-weight:600;

    font-size:16px;

    transition:0.3s;

    box-shadow:
    0 12px 30px rgba(37,99,235,0.25);
}

.services-btn a:hover{

    background:#1d4ed8;

    transform:translateY(-4px);
}

/* MOBILE */

@media(max-width:768px){

    .services{

        padding:90px 0;
    }

    .section-title h2{

        font-size:38px;
    }

    .section-title p{

        font-size:16px;
    }

    .service-card{

        padding:30px;
    }

    .service-card h3{

        font-size:24px;
    }
}



/* =========================
   CLIENTS SECTION
========================= */

.clients{

    padding:120px 0;

    background:#ffffff;
}

/* TITLE */

.section-title{

    text-align:center;

    margin-bottom:70px;
}

/* BADGE */

.section-badge{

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

.section-title h2{

    font-size:58px;

    margin-bottom:20px;

    color:#0f172a;

    font-weight:800;
}

/* TEXT */

.section-title p{

    max-width:850px;

    margin:auto;

    color:#64748b;

    line-height:1.9;

    font-size:19px;
}

/* GRID */

.clients-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(280px,1fr));

    gap:35px;

    align-items:center;
}

/* CARD */

.client-card{

    background:#f8fafc;

    border:1px solid rgba(0,0,0,0.05);

    border-radius:30px;

    height:220px;

    display:flex;

    align-items:center;

    justify-content:center;

    padding:40px;

    transition:0.4s;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.04);
}

.client-card:hover{

    transform:translateY(-8px);

    background:white;

    box-shadow:
    0 20px 50px rgba(0,0,0,0.08);
}

/* IMAGE */

.client-card img{

    max-width:220px;

    max-height:100px;

    object-fit:contain;

    filter:grayscale(100%);

    opacity:0.8;

    transition:0.3s;
}

.client-card:hover img{

    filter:none;

    opacity:1;
}

/* MOBILE */

@media(max-width:768px){

    .clients{

        padding:90px 0;
    }

    .section-title h2{

        font-size:38px;
    }

    .section-title p{

        font-size:16px;
    }

    .client-card{

        height:180px;
    }

    .client-card img{

        max-width:180px;
    }
}
</style>

</head>

<body>

<?php include 'components/navbar.php'; ?>

<!-- HERO -->

<section class="hero">

<div class="container">

<div class="hero-grid">

<div>

<div class="badge">

AI • CLOUD • ANALYTICS • ENTERPRISE

</div>

<h1>

Transforming Businesses With
<span>Digital Intelligence</span>

</h1>

<p>

Azyntrex Tech Services Pvt Ltd helps
modern businesses scale using enterprise
software, AI automation, cloud systems,
data intelligence, and next-generation
digital transformation solutions.

</p>

<div class="hero-btns">

<a href="/services" class="btn btn-primary">

<i class="fas fa-arrow-right"></i>

Explore Services

</a>

<a href="/contact" class="btn btn-outline">

<i class="fas fa-phone"></i>

Book Consultation

</a>

</div>

</div>

<div class="hero-image">

<img
src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=1200&auto=format&fit=crop"
alt="Enterprise Technology"
>

</div>

</div>

</div>

</section>

<!-- STATS -->

<section class="stats">

<div class="container">

<div class="stats-grid">

<div class="stat-card">

<h2>10+</h2>

<p>Projects Delivered</p>

</div>

<div class="stat-card">

<h2>10+</h2>

<p>Enterprise Clients</p>

</div>

<div class="stat-card">

<h2>99.99%</h2>

<p>Client Satisfaction</p>

</div>

<div class="stat-card">

<h2>24/7</h2>

<p>Technical Support</p>

</div>

</div>

</div>

</section>

<!-- SERVICES -->

<section class="services">

<div class="container">

<div class="section-title">

<h2>Our Core Capabilities</h2>

<p>

Building scalable digital ecosystems
for startups, enterprises, and modern businesses.

</p>

</div>

<div class="services-grid">

<div class="service-card">

<div class="icon">

<i class="fas fa-code"></i>

</div>

<h3>Enterprise Development</h3>

<p>

Custom platforms, SaaS applications,
and scalable web ecosystems.

</p>

</div>

<div class="service-card">

<div class="icon">

<i class="fas fa-robot"></i>

</div>

<h3>AI Automation</h3>

<p>

AI workflows, automation systems,
and machine intelligence solutions.

</p>

</div>

<div class="service-card">

<div class="icon">

<i class="fas fa-cloud"></i>

</div>

<h3>Cloud Infrastructure</h3>

<p>

Secure cloud deployments,
DevOps systems, and enterprise hosting.

</p>

</div>

</div>

</div>

</section>

<!-- PROCESS -->

<section class="process">

<div class="container">

<div class="section-title">

<h2>How We Deliver</h2>

<p>

A strategic execution framework
focused on scale, innovation, and measurable growth.

</p>

</div>

<div class="process-grid">

<div class="process-card">

<div class="process-number">01</div>

<h3>Discovery</h3>

<p>

Business analysis, planning,
and technical roadmap creation.

</p>

</div>

<div class="process-card">

<div class="process-number">02</div>

<h3>Engineering</h3>

<p>

Scalable architecture,
design systems, and development workflows.

</p>

</div>

<div class="process-card">

<div class="process-number">03</div>

<h3>Deployment</h3>

<p>

Cloud deployment,
security optimization,
and scaling infrastructure.

</p>

</div>

<div class="process-card">

<div class="process-number">04</div>

<h3>Growth</h3>

<p>

Continuous optimization,
analytics, automation,
and digital acceleration.

</p>

</div>

</div>

</div>

</section>


<!-- CLIENTS SECTION -->

<section class="clients">

    <div class="container">

        <!-- TITLE -->

        <div class="section-title">

            <span class="section-badge">

                TRUSTED BY CLIENTS

            </span>

            <h2>

                Our Valuable Clients

            </h2>

            <p>

                Empowering businesses with intelligent digital solutions,
                enterprise systems, and scalable technology partnerships.

            </p>

        </div>

        <!-- CLIENT GRID -->

        <div class="clients-grid">

            <!-- CLIENT 1 -->

            <div class="client-card">

                <img
                src="images/client1.png"
                alt="Client Logo">

            </div>

            <!-- CLIENT 2 -->

            <div class="client-card">

                <img
                src="images/client2.png"
                alt="Client Logo">

            </div>

        </div>

    </div>

</section>
<!-- PARTNERS SECTION -->

<section class="partners">

    <div class="container">

        <!-- TITLE -->

        <div class="section-title">

            <h2>
                Trusted Technology Ecosystem
                Powering Modern Digital Innovation
            </h2>

            <p>
                Leveraging industry-leading platforms,
                cloud infrastructure, AI tools,
                and enterprise technologies used by
                modern IT service companies worldwide.
            </p>

        </div>

        <!-- GRID -->

        <div class="partners-grid">

            <!-- AWS -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/commons/9/93/Amazon_Web_Services_Logo.svg"
                alt="AWS">

                <h3>AWS</h3>

            </div>

            <!-- GOOGLE CLOUD -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/commons/5/51/Google_Cloud_logo.svg"
                alt="Google Cloud">

                <h3>GOOGLE CLOUD</h3>

            </div>

            <!-- MICROSOFT -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg"
                alt="Microsoft">

                <h3>MICROSOFT</h3>

            </div>

            <!-- IBM -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/commons/5/51/IBM_logo.svg"
                alt="IBM">

                <h3>IBM</h3>

            </div>

            <!-- DIGITAL OCEAN -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/commons/f/ff/DigitalOcean_logo.svg"
                alt="DigitalOcean">

                <h3>DIGITALOCEAN</h3>

            </div>

            <!-- CLOUDFLARE -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/commons/4/4b/Cloudflare_Logo.svg"
                alt="Cloudflare">

                <h3>CLOUDFLARE</h3>

            </div>

            <!-- GITHUB -->

            <div class="partner-card">

                <img
                src="https://github.githubassets.com/images/modules/logos_page/GitHub-Mark.png"
                alt="GitHub">

                <h3>GITHUB</h3>

            </div>

            <!-- DOCKER -->

            <div class="partner-card">

                <img
                src="https://www.docker.com/wp-content/uploads/2022/03/Moby-logo.png"
                alt="Docker">

                <h3>DOCKER</h3>

            </div>

            <!-- KUBERNETES -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/commons/3/39/Kubernetes_logo_without_workmark.svg"
                alt="Kubernetes">

                <h3>KUBERNETES</h3>

            </div>

            <!-- MYSQL -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/en/d/dd/MySQL_logo.svg"
                alt="MySQL">

                <h3>MYSQL</h3>

            </div>

            <!-- MONGODB -->

            <div class="partner-card">

                <img
                src="https://webassets.mongodb.com/_com_assets/cms/mongodb_logo1-76twgcu2dm.png"
                alt="MongoDB">

                <h3>MONGODB</h3>

            </div>

            <!-- VERCEL -->

            <div class="partner-card">

                <img
                src="https://assets.vercel.com/image/upload/front/favicon/vercel/180x180.png"
                alt="Vercel">

                <h3>VERCEL</h3>

            </div>

            <!-- OPENAI -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/commons/4/4d/OpenAI_Logo.svg"
                alt="OpenAI">

                <h3>OPENAI</h3>

            </div>

            <!-- NODEJS -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/commons/d/d9/Node.js_logo.svg"
                alt="NodeJS">

                <h3>NODEJS</h3>

            </div>

            <!-- REACT -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/commons/a/a7/React-icon.svg"
                alt="React">

                <h3>REACT</h3>

            </div>

            <!-- FIGMA -->

            <div class="partner-card">

                <img
                src="https://upload.wikimedia.org/wikipedia/commons/3/33/Figma-logo.svg"
                alt="Figma">

                <h3>FIGMA</h3>

            </div>

        </div>

    </div>

</section>



<!-- INDUSTRIES SECTION -->

<section class="industries">

    <div class="container">

        <!-- TITLE -->

        <div class="section-title">

            <h2>
                Industries We Serve
            </h2>

            <p>
                Delivering intelligent digital solutions,
                enterprise systems, AI automation,
                analytics, and scalable technology platforms
                tailored for modern industries.
            </p>

        </div>

        <!-- GRID -->

        <div class="industries-grid">

            <!-- MEDICAL -->

            <div
            class="industry-card"
            style="
            background-image:
            linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.65)),
            url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=1200&auto=format&fit=crop');
            ">

                <div class="industry-tag">

                    HEALTHCARE + AI

                </div>

                <h3>Medical & Healthcare</h3>

                <p>

                    AI diagnostics, hospital systems,
                    telemedicine platforms,
                    healthcare analytics, and patient automation.

                </p>

            </div>

            <!-- ANIMATION -->

            <div
            class="industry-card"
            style="
            background-image:
            linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.65)),
            url('https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?q=80&w=1200&auto=format&fit=crop');
            ">

                <div class="industry-tag">

                    CREATIVE + MEDIA

                </div>

                <h3>Animation & VFX</h3>

                <p>

                    Rendering infrastructure,
                    animation pipelines,
                    studio management systems,
                    and media cloud workflows.

                </p>

            </div>

            <!-- TECHNOLOGY -->

            <div
            class="industry-card"
            style="
            background-image:
            linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.65)),
            url('https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=1200&auto=format&fit=crop');
            ">

                <div class="industry-tag">

                    SaaS + CLOUD

                </div>

                <h3>Technology & SaaS</h3>

                <p>

                    Enterprise SaaS,
                    cloud-native applications,
                    AI integrations,
                    and scalable infrastructure.

                </p>

            </div>

            <!-- FINANCE -->

            <div
            class="industry-card"
            style="
            background-image:
            linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.65)),
            url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=1200&auto=format&fit=crop');
            ">

                <div class="industry-tag">

                    FINTECH + BFSI

                </div>

                <h3>Banking & Finance</h3>

                <p>

                    Fraud analytics,
                    secure transaction systems,
                    digital banking,
                    and financial automation.

                </p>

            </div>

            <!-- RETAIL -->

            <div
            class="industry-card"
            style="
            background-image:
            linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.65)),
            url('https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?q=80&w=1200&auto=format&fit=crop');
            ">

                <div class="industry-tag">

                    COMMERCE + RETAIL

                </div>

                <h3>Retail & eCommerce</h3>

                <p>

                    Smart inventory,
                    recommendation systems,
                    analytics,
                    and omnichannel platforms.

                </p>

            </div>

            <!-- EDUCATION -->

            <div
            class="industry-card"
            style="
            background-image:
            linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.65)),
            url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1200&auto=format&fit=crop');
            ">

                <div class="industry-tag">

                    EDTECH + LMS

                </div>

                <h3>Education & eLearning</h3>

                <p>

                    Learning platforms,
                    student analytics,
                    virtual classrooms,
                    and AI tutoring systems.

                </p>

            </div>

            <!-- MORE INDUSTRIES -->

            <div class="industry-mini">Manufacturing</div>
            <div class="industry-mini">Real Estate</div>
            <div class="industry-mini">Logistics</div>
            <div class="industry-mini">Travel & Tourism</div>
            <div class="industry-mini">Gaming</div>
            <div class="industry-mini">Media & Entertainment</div>
            <div class="industry-mini">Automotive</div>
            <div class="industry-mini">Construction</div>
            <div class="industry-mini">Telecommunications</div>
            <div class="industry-mini">Legal Services</div>
            <div class="industry-mini">Food & Restaurants</div>
            <div class="industry-mini">Agriculture</div>
            <div class="industry-mini">Energy & Utilities</div>
            <div class="industry-mini">Pharmaceuticals</div>
            <div class="industry-mini">Human Resources</div>
            <div class="industry-mini">Insurance</div>
            <div class="industry-mini">Event Management</div>
            <div class="industry-mini">Sports & Fitness</div>
            <div class="industry-mini">Government & Public Sector</div>
            <div class="industry-mini">NGOs & Nonprofits</div>

        </div>

    </div>

</section>

<!-- SERVICES SECTION -->

<section class="services">

    <div class="container">

        <!-- TITLE -->

        <div class="section-title">

            <span class="section-badge">

                OUR EXPERTISE

            </span>

            <h2>

                Services We Offer

            </h2>

            <p>

                Delivering enterprise-grade digital solutions,
                AI systems, cloud infrastructure,
                automation platforms, and scalable technologies
                engineered for modern businesses.

            </p>

        </div>

        <!-- GRID -->

        <div class="services-grid">

            <!-- CARD -->

            <div class="service-card">

                <div class="service-icon">

                    <i class="fas fa-code"></i>

                </div>

                <h3>Web Development</h3>

                <p>

                    Enterprise websites,
                    SaaS platforms,
                    scalable portals,
                    and modern web applications.

                </p>

            </div>

            <!-- CARD -->

            <div class="service-card">

                <div class="service-icon">

                    <i class="fas fa-robot"></i>

                </div>

                <h3>AI Solutions</h3>

                <p>

                    AI automation,
                    intelligent chatbots,
                    machine learning,
                    and workflow systems.

                </p>

            </div>

            <!-- CARD -->

            <div class="service-card">

                <div class="service-icon">

                    <i class="fas fa-cloud"></i>

                </div>

                <h3>Cloud Infrastructure</h3>

                <p>

                    Scalable hosting,
                    cloud migration,
                    DevOps automation,
                    and enterprise deployment.

                </p>

            </div>

            <!-- CARD -->

            <div class="service-card">

                <div class="service-icon">

                    <i class="fas fa-mobile-screen"></i>

                </div>

                <h3>Mobile Apps</h3>

                <p>

                    Android, iOS,
                    Flutter,
                    and enterprise mobile applications.

                </p>

            </div>

            <!-- CARD -->

            <div class="service-card">

                <div class="service-icon">

                    <i class="fas fa-shield-halved"></i>

                </div>

                <h3>Cyber Security</h3>

                <p>

                    Infrastructure protection,
                    penetration testing,
                    and enterprise security systems.

                </p>

            </div>

            <!-- CARD -->

            <div class="service-card">

                <div class="service-icon">

                    <i class="fas fa-chart-line"></i>

                </div>

                <h3>Digital Marketing</h3>

                <p>

                    SEO optimization,
                    branding,
                    analytics,
                    and growth acceleration.

                </p>

            </div>

        </div>

        <!-- BUTTON -->

        <div class="services-btn">

            <a href="/services.php">

                Explore All Services

                <i class="fas fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>
<!-- CTA -->

<section class="cta">

<div class="container">

<div class="cta-box">

<h2>

Ready To Build The Future?

</h2>

<p>

Partner with Azyntrex Tech Services Pvt Ltd
to accelerate innovation with enterprise-grade
technology and intelligent digital systems.

</p>

<a href="/contact" class="btn btn-outline">

Start Your Project

</a>

</div>

</div>

</section>
<?php include 'components/contact.php'; ?>
<?php include 'components/footer.php'; ?>

<script src="/assets/js/navbar.js"></script>

</body>

</html>