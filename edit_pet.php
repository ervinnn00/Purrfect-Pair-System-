<?php
$active_page = 'admin_pets';
include 'header.php';

// --- AUTHENTICATION CHECK ---
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
// --- END AUTH CHECK ---

$error = '';
$pet = null;

// --- 1. Check for ID and Fetch Pet Data ---
if (!isset($_GET['id'])) {
    header("Location: pets.php");
    exit();
}
$pet_id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM pets WHERE id = ?");
$stmt->bind_param("i", $pet_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 1) {
    $pet = $result->fetch_assoc();
} else {
    // No pet found, redirect
    header("Location: pets.php");
    exit();
}
$stmt->close();


// --- 2. Handle Form Submission (Update) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $species = trim($_POST['species']);
    $breed = trim($_POST['breed']);
    $gender = trim($_POST['gender']);
    $description = trim($_POST['description']);
    $age = filter_var($_POST['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    $current_image_url = $pet['image_url']; // Get existing image URL

    // Validate inputs
    if (empty($name) || empty($species) || empty($breed) || empty($gender) || empty($description) || $age === false) {
        $error = "All fields are required and age must be a valid number.";
    } else {
        // --- Handle File Upload (Optional) ---
        // Only if a new file is uploaded
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/';
            
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = basename($_FILES['image']['name']);
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($fileExt, $allowedExts)) {
                $newFileName = uniqid('pet_', true) . '.' . $fileExt;
                $destPath = $uploadDir . $newFileName;
                
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    // Delete old image if it exists and is different
                    if ($current_image_url && file_exists($current_image_url) && strpos($current_image_url, 'uploads/') === 0 && $current_image_url != $destPath) {
                        unlink($current_image_url);
                    }
                    $current_image_url = $destPath; // Set new image path
                } else {
                    $error = "Error moving new uploaded file.";
                }
            } else {
                $error = "Invalid new file type.";
            }
        } // End file upload check

        // --- Update Database ---
        if (empty($error)) {
            $update_sql = "UPDATE pets SET name = ?, species = ?, breed = ?, age = ?, gender = ?, description = ?, image_url = ? WHERE id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("sssisssi", $name, $species, $breed, $age, $gender, $description, $current_image_url, $pet_id);

            if ($stmt->execute()) {
                $stmt->close();
                // To display updated data, we need to refresh the $pet variable if we want to stay on the page.
                // For simplicity, we redirect back to the main admin page.
                echo "<script>alert('Pet updated successfully'); window.location.href = 'pets.php';</script>";
                exit;
            } else {
                $error = "Database error: " . $stmt->error;
            }
        }
    }
} // End POST check

?>

<main class="container">
    <section class="form-section">
        <h2>Edit Pet: <?php echo htmlspecialchars($pet['name']); ?></h2>
        
        <?php if (!empty($error)): ?>
            <div class="form-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="edit_pet.php?id=<?php echo $pet_id; ?>" enctype="multipart/form-data" class="adopt-form">
            <label for="name">Pet Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($pet['name']); ?>" required>

            <label for="species">Species (Dog Size):</label>
            <select id="species" name="species" required>
                <option value="Small Dog" <?php echo ($pet['species'] == 'Small Dog') ? 'selected' : ''; ?>>Small Dog</option>
                <option value="Medium Dog" <?php echo ($pet['species'] == 'Medium Dog') ? 'selected' : ''; ?>>Medium Dog</option>
                <option value="Large Dog" <?php echo ($pet['species'] == 'Large Dog') ? 'selected' : ''; ?>>Large Dog</option>
                <option value="Cat" <?php echo ($pet['species'] == 'Cat') ? 'selected' : ''; ?>>Cat</option>
                <option value="Bird" <?php echo ($pet['species'] == 'Bird') ? 'selected' : ''; ?>>Bird</option>
                <option value="Reptile" <?php echo ($pet['species'] == 'Reptile') ? 'selected' : ''; ?>>Reptile</option>
                <option value="Other" <?php echo ($pet['species'] == 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>

            <label for="breed">Breed:</label>
            <input type="text" id="breed" name="breed" value="<?php echo htmlspecialchars($pet['breed']); ?>" required>

            <label for="age">Age (in years):</label>
            <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($pet['age']); ?>" min="0" required>

            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="Male" <?php echo ($pet['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo ($pet['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
            </select>

            <label for="description">Description:</label>
            <textarea id="description" name="description" required><?php echo htmlspecialchars($pet['description']); ?></textarea>

            <label for="image">Upload New Image (Optional):</label>
            <p style="font-size: 0.8rem; color: #777; margin-bottom: 1rem;">
                Current Image: <br>
                <img src="<?php echo htmlspecialchars($pet['image_url']); ?>" alt="Current" style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
                <br>Only upload a new file if you want to replace this one.
            </p>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.gif">

            <button type="submit">Update Pet</button>
        </form>
    </section>
</main>

<?php include 'footer.php'; ?>