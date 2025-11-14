<?php 
// No active page, as it's a confirmation screen.
include 'header.php'; 
?>
<title>Thank You! - The Purrfect Pair</title>
<style>
    /* You can move this to style.css if you prefer */
    .thank-you-container {
        background: white;
        padding: 2rem 3rem;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        text-align: center;
        max-width: 450px;
        margin: 4rem auto;
    }
    .thank-you-container h1 {
        color: #4CAF50;
        margin-bottom: 1rem;
    }
    .thank-you-container p {
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }
    .thank-you-container a {
        text-decoration: none;
        color: white;
        background-color: #ff6f61; /* Match site theme */
        padding: 0.7rem 1.5rem;
        border-radius: 30px; /* Match site theme */
        font-weight: bold;
        transition: background-color 0.3s ease;
    }
    .thank-you-container a:hover {
        background-color: #e55d50; /* Match site theme */
    }
</style>

<main>
    <div class="thank-you-container">
        <h1>Thank You!</h1>
        <p>Your adoption registration has been received. We will contact you soon.</p>
        <a href="index.php">Return to Home</a>
    </div>
</main>

<?php include 'footer.php'; ?>