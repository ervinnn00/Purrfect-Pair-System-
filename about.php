<?php 
$active_page = 'about';
include 'header.php'; 
?>
<title>About Us - The Purrfect Pair</title>
<style>
    /* Specific styles for About page image */
    .about-image {
        width: 100%; 
        max-width: 900px; 
        height: auto; 
        display: block; 
        margin: 0 auto 2rem auto; 
        border-radius: 12px;
    }
    .about-section {
        margin-bottom: 2rem;
    }
    .about-section h3 {
        color: #ff6f61; 
        margin-bottom: 0.75rem; 
        font-size: 25px;
    }
    .about-list {
        padding-left: 1.25rem; 
        color: #555; 
        font-size: 1rem; 
        line-height: 1.6;
    }
</style>

<main class="container" style="max-width: 900px; margin: 2rem auto; padding: 0 2rem;">
    <h2 style="color: #ff6f61; text-align: center; margin-bottom: 2rem; font-size: 35px;">About Us</h2>

    <img src="https://nolisoli.ph/wp-content/uploads/2017/08/rsz_2017_noli_september_feature_stray_no_more_5.jpg" 
      alt="about us" 
      class="about-image" />

    <section class="about-section">
        <h3>Our Mission</h3>
        <p>At The Purrfect Pair, our mission is to connect loving families with pets in need of forever homes. We believe every animal deserves a safe, caring environment where they can thrive and bring joy to their new families.</p>
    </section>

    <section class="about-section">
        <h3>Our Team</h3>
        <p>We are a passionate group of animal lovers, volunteers, and pet advocates dedicated to rescuing and rehoming pets. Our team works tirelessly to ensure that every adoption is smooth, safe, and beneficial for both pets and adopters.</p>
    </section>

    <section class="about-section">
        <h3>How the Adoption Process Works</h3>
        <ol class="about-list">
            <li>Browse our listings of available pets and find your perfect companion.</li>
            <li>Register your interest by filling out our adoption form.</li>
            <li>Our team will review your application and contact you for a possible meet-and-greet.</li>
            <li>Complete the adoption paperwork and welcome your new pet home!</li>
            <li>We provide ongoing support to ensure a happy, healthy life for your pet.</li>
        </ol>
    </section>
</main>

<?php include 'footer.php'; ?>