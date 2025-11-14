<?php 
$active_page = 'home';
include 'header.php'; 

// --- Fetch all pet categories (SQL adjusted to fetch ALL pets, regardless of availability) ---
$small_dogs_sql = "SELECT * FROM pets WHERE species = 'Small Dog' ORDER BY created_at DESC";
$small_dogs_result = $conn->query($small_dogs_sql);

$medium_dogs_sql = "SELECT * FROM pets WHERE species = 'Medium Dog' ORDER BY created_at DESC";
$medium_dogs_result = $conn->query($medium_dogs_sql);

$large_dogs_sql = "SELECT * FROM pets WHERE species = 'Large Dog' ORDER BY created_at DESC";
$large_dogs_result = $conn->query($large_dogs_sql);

$cats_sql = "SELECT * FROM pets WHERE species = 'Cat' ORDER BY created_at DESC";
$cats_result = $conn->query($cats_sql);

$other_pets_sql = "SELECT * FROM pets WHERE species NOT IN ('Small Dog', 'Medium Dog', 'Large Dog', 'Cat') ORDER BY created_at DESC";
$other_pets_result = $conn->query($other_pets_sql);

/**
 * A helper function to display a list of pets for a specific category.
 */
function display_pet_list($result, $no_pets_message = "No pets available in this category right now.") {
    if ($result && $result->num_rows > 0) {
        echo '<div class="pet-list">';
        while ($row = $result->fetch_assoc()) {
            // Determine display status and button based on 'available' column (1=Available, 0=Adopted)
            $is_available = (int)$row['available'] === 1;
            $status_class = $is_available ? 'status-available' : 'status-adopted';
            $status_text = $is_available ? 'Available' : 'ADOPTED';
            $button_html = $is_available 
                ? '<a href="register_form.php?pet=' . urlencode($row['name']) . '" class="adopt-btn"><b>ADOPT ME</b></a>'
                : '<button class="adopt-btn adopted-btn" disabled>ADOPTED</button>';
            ?>
            <div class="card">
                <img class="pet-photo" src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="Image of <?php echo htmlspecialchars($row['name']); ?>">
                <h3><?php echo htmlspecialchars($row['name']); ?>
                    <span class="status-badge-mini <?php echo $status_class; ?>">
                </h3>
                <p><strong>Breed:</strong> <?php echo htmlspecialchars($row['breed']); ?></p>
                <p><strong>Age:</strong> <?php echo htmlspecialchars($row['age']); ?> years</p>
                <p><strong>Gender:</strong> <?php echo htmlspecialchars($row['gender']); ?></p>
                <p class="pet-description"><?php echo htmlspecialchars(substr($row['description'], 0, 100)) . '...'; ?></p>
                <?php echo $button_html; ?>
            </div>
            <?php
        }
        echo '</div>'; // End .pet-list
    } else {
        echo '<p class="no-records">' . $no_pets_message . '</p>';
    }
}
?>

<main class="container" style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
    <h1 style="color: #ff6f61; text-align: center; margin-bottom: 2rem; font-size: 2.5rem;">Available Pets for Adoption 🐾</h1>

    <section class="pet-category">
        <h2 class="pet-section-title">Small Dogs</h2>
        <?php display_pet_list($small_dogs_result, "No small dogs available for adoption right now."); ?>
    </section>

    <section class="pet-category">
        <h2 class="pet-section-title">Medium Dogs</h2>
        <?php display_pet_list($medium_dogs_result, "No medium dogs available for adoption right now."); ?>
    </section>

    <section class="pet-category">
        <h2 class="pet-section-title">Large Dogs</h2>
        <?php display_pet_list($large_dogs_result, "No large dogs available for adoption right now."); ?>
    </section>

    <section class="pet-category">
        <h2 class="pet-section-title">Cats</h2>
        <?php display_pet_list($cats_result, "No cats available for adoption right now."); ?>
    </section>

    <section class="pet-category">
        <h2 class="pet-section-title">Other Pets</h2>
        <?php display_pet_list($other_pets_result, "No other pets available for adoption right now."); ?>
    </section>

</main>

<?php include 'footer.php'; ?>