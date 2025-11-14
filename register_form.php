<?php 
$active_page = 'register';
include 'header.php'; 

// --- Get all available pet names for the dropdown ---
$pets = [];
$result = $conn->query("SELECT name FROM pets WHERE available = 1 ORDER BY name ASC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pets[] = $row['name'];
    }
}

// --- Check if a pet was pre-selected from the 'Adopt Me' button ---
$selected_pet = isset($_GET['pet']) ? trim($_GET['pet']) : '';
?>

<main class="container">
    <section class="form-section">
        <h2>Adoption Registration Form</h2>
        <form action="register.php" method="POST" class="adopt-form" onsubmit="return validateForm()">
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" required maxlength="100">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required maxlength="100">

            <label for="phone">Phone:</label>
            <input type="tel" id="phone" name="phone" maxlength="20">

            <label for="pet">Pet Interested In:</label>
            <select id="pet" name="pet_type" required>
                <option value="" disabled <?php echo empty($selected_pet) ? 'selected' : ''; ?>>Select a pet</option>
                
                <?php foreach ($pets as $pet): ?>
                    <?php
                    // This checks if the current pet in the loop matches the one from the URL
                    $is_selected = ($pet === $selected_pet) ? 'selected' : '';
                    ?>
                    <option value="<?php echo htmlspecialchars($pet); ?>" <?php echo $is_selected; ?>>
                        <?php echo htmlspecialchars($pet); ?>
                    </option>
                <?php endforeach; ?>
                
            </select>

            <label for="adoption_reason">Reason for Adoption:</label>
            <textarea id="adoption_reason" name="adoption_reason" rows="4" required></textarea>

            <button type="submit">Submit Registration</button>
        </form>
    </section>
</main>

<?php include 'footer.php'; ?>