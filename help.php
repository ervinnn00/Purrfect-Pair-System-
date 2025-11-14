<?php 
$active_page = 'help';
include 'header.php'; 
?>
<title>How to Help - The Purrfect Pair</title>
<style>
    .shelter-img {
        width: 100%;
        max-width: 900px;
        display: block;
        margin: 0 auto 2rem auto;
        border-radius: 10px;
    }
    .btn-link {
        display: inline-block;
        margin-top: 0.5rem;
        padding: 0.4rem 0.8rem;
        background-color: #ff6f61;
        color: white;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }
    .btn-link:hover {
        background-color: #e55d50;
    }
    .help-title {
        color: #ff6f61; 
        text-align: center; 
        margin-bottom: 2rem; 
        font-size: 35px;
    }
    .help-intro {
        color: #555; 
        font-size: 25px; 
        margin-bottom: 1.5rem;
    }
    .shelter-list {
        list-style-type: none; 
        padding-left: 0; 
        font-size: 1rem;
    }
    .shelter-list li {
        margin-bottom: 2rem;
    }
    .shelter-list strong {
        color: #ff6f61; 
        font-size: 25px;
    }
    .help-outro {
        color: #555; 
        font-size: 1.1rem;
    }
</style>

<main class="container" style="max-width: 900px; margin: 3rem auto; padding: 0 2rem;">
    <h1 class="help-title">How to Help</h1>

    <img src="https://pawssionproject.org.ph/wp-content/uploads/2023/07/photo_2023-07-20_12-18-50.jpg" alt="Support Animal Shelters" class="shelter-img">

    <p class="help-intro">
        Supporting local shelters is a wonderful way to help pets in need. Here are some trusted organizations you can contribute to:
    </p>
    <ul class="shelter-list">
        <li>
            <strong>Pawssion Project</strong><br/>
            A dedicated shelter focused on rescuing and rehabilitating stray animals.<br/>
            <a href="https://pawssionproject.org.ph/" target="_blank" rel="noopener" class="btn-link">Visit their website</a>
        </li>
        <li>
            <strong>PAWS Philippines</strong><br/>
            One of the leading animal welfare organizations committed to the protection of animal rights.<br/>
            <a href="https://paws.org.ph/" target="_blank" rel="noopener" class="btn-link">Visit their website</a>
        </li>
        <li>
            <strong>CARA Welfare Philippines</strong><br/>
            Caring for abandoned and abused animals through rescue, rehabilitation, and adoption.<br/>
            <a href="https://www.caraphil.org/" target="_blank" rel="noopener" class="btn-link">Visit their website</a>
        </li>
    </ul>

    <p class="help-outro">
        You can help by donating, volunteering, fostering pets, or spreading awareness. Every small action counts!
    </p>
</main>

<?php include 'footer.php'; ?>