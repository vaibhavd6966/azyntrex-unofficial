<?php include 'services-data.php'; ?>

<section class="home-services">

<div class="container">

<div class="section-title">

<h2>Services We Offer</h2>

<p>

Enterprise-grade technology solutions
designed for modern businesses,
startups, and digital ecosystems.

</p>

</div>

<div class="services-grid">

<?php foreach($services as $service){ ?>

<div class="service-card">

<img
src="<?php echo $service['image']; ?>"
alt="<?php echo $service['title']; ?>"
>

<div class="service-content">

<h3>

<?php echo $service['title']; ?>

</h3>

<p>

<?php echo $service['short']; ?>

</p>

<a
href="/services.php#<?php echo $service['slug']; ?>"
class="service-btn"
>

Learn More

</a>

</div>

</div>

<?php } ?>

</div>

</div>

</section>

<?php include 'components/footer.php'; ?>