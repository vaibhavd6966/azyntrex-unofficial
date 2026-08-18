<?php include 'components/services-data.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Services | Azyntrex</title>

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<link rel="stylesheet" href="/assets/css/navbar.css">
<link rel="stylesheet" href="/assets/css/footer.css">
<link rel="stylesheet" href="/assets/css/contact.css">
<style>

body{
    font-family:Poppins;
    margin:0;
    background:#f8fafc;
}

/* HERO */

.services-hero{

    padding:180px 0 100px;

    text-align:center;

    background:white;
}

.services-hero h1{

    font-size:68px;

    margin-bottom:20px;
}

.services-hero p{

    max-width:850px;

    margin:auto;

    line-height:1.9;

    color:#64748b;
}

/* SECTION */

.service-section{

    padding:100px 0;

    border-bottom:1px solid rgba(0,0,0,0.05);
}

.container{

    width:90%;

    max-width:1250px;

    margin:auto;
}

.service-grid{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:70px;

    align-items:center;
}

/* IMAGE */

.service-image img{

    width:100%;

    border-radius:30px;
}

/* TEXT */

.service-content h2{

    font-size:52px;

    margin-bottom:25px;
}

.service-content p{

    color:#64748b;

    line-height:1.9;

    margin-bottom:30px;
}

/* FEATURES */

.features{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(220px,1fr));

    gap:18px;
}

.feature{

    background:white;

    padding:18px;

    border-radius:16px;

    font-weight:600;

    box-shadow:
    0 5px 20px rgba(0,0,0,0.04);
}

@media(max-width:900px){

    .service-grid{

        grid-template-columns:1fr;
    }

    .services-hero h1{

        font-size:42px;
    }

    .service-content h2{

        font-size:36px;
    }
}

</style>

</head>

<body>

<?php include 'components/navbar.php'; ?>

<!-- HERO -->

<section class="services-hero">

<div class="container">

<h1>Services We Offer</h1>

<p>

Scalable enterprise technology services
designed for startups, enterprises,
and modern digital ecosystems.

</p>

</div>

</section>

<!-- SERVICES -->

<?php foreach($services as $service){ ?>

<section
class="service-section"
id="<?php echo $service['slug']; ?>"
>

<div class="container">

<div class="service-grid">

<div class="service-image">

<img
src="<?php echo $service['image']; ?>"
alt="<?php echo $service['title']; ?>"
>

</div>

<div class="service-content">

<h2>

<?php echo $service['title']; ?>

</h2>

<p>

<?php echo $service['description']; ?>

</p>

<div class="features">

<?php foreach($service['features'] as $feature){ ?>

<div class="feature">

<?php echo $feature; ?>

</div>

<?php } ?>

</div>

</div>

</div>

</div>

</section>

<?php } ?>


<?php include 'components/contact.php'; ?>

<?php include 'components/footer.php'; ?>

<script src="/assets/js/navbar.js"></script>

</body>

</html>