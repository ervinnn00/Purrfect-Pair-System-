<?php 
$active_page = 'admin';
include 'header.php'; // Use the new header

// --- AUTHENTICATION CHECK ---
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
// --- END AUTH CHECK ---

$error = '';
$uploadDir = 'uploads/'; // Ensure this directory exists and is writable

if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        $error = "Error: Failed to create uploads directory. Please create it manually.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {
    
    // Use trim for clean data
    $name = trim($_POST['name']);
    $species = trim($_POST['species']); // This now comes from a select
    $breed = trim($_POST['breed']);
    $gender = trim($_POST['gender']);
    $description = trim($_POST['description']);
    
    $age = filter_var($_POST['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    if ($age === false) {
         $error = "Invalid age provided. Must be a number (0 or greater).";
    }

    // Check if required fields are empty
    if (empty($name) || empty($species) || empty($breed) || empty($gender) || empty($description)) {
        $error = "Please fill out all required fields.";
    }

    if (empty($error) && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // File upload logic (unchanged, it's good)
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $fileSize = $_FILES['image']['size'];

        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedExts)) {
            $error = "Invalid file type. Allowed: jpg, jpeg, png, gif.";
        } elseif ($fileSize > 5 * 1024 * 1024) { // 5MB limit
            $error = "File size exceeds 5MB limit.";
        } else {
            $newFileName = uniqid('pet_', true) . '.' . $fileExt;
            $destPath = $uploadDir . $newFileName; 

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                
                $insert_sql = "INSERT INTO pets (name, species, breed, age, gender, description, image_url, available) VALUES (?, ?, ?, ?, ?, ?, ?, 1)";
                $stmt = $conn->prepare($insert_sql);
                $stmt->bind_param("sssisss", $name, $species, $breed, $age, $gender, $description, $destPath);

                if ($stmt->execute()) {
                    $stmt->close();
                    echo "<script>alert('Pet added successfully'); window.location.href = 'pets.php';</script>";
                    exit; // Stop script execution after redirect
                } else {
                    $error = "Database error: " . $stmt->error;
                    $stmt->close();
                }
            } else {
                $error = "Error moving the uploaded file.";
            }
        }
    } elseif (empty($error)) {
        $error = "File upload failed or no file was selected. Error code: " . ($_FILES['image']['error'] ?? 'N/A');
    }
}
?>

<main class="container">
    <section class="form-section">
        <h2>Add a New Pet</h2>
        
        <?php if (!empty($error)): ?>
            <div class="form-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="add_pet.php" enctype="multipart/form-data" class="adopt-form">
            <label for="name">Pet Name:</label>
            <input type="text" id="name" name="name" placeholder="Pet's Name" required maxlength="100" />

            <!-- This is the new Species dropdown for better data -->
            <label for="species">Species:</label>
            <select id="species" name="species" required>
                <option value="" disabled selected>Select a species</option>
                <option value="Small Dog">Small Dog</option>
                <option value="Medium Dog">Medium Dog</option>
                <option value="Large Dog">Large Dog</option>
                <option value="Cat">Cat</option>
                <option value="Other">Other</option>
            </select>

            <label for="breed">Breed:</label>
            <input type="text" id="breed" name="breed" placeholder="e.g., Golden Retriever, Tabby" required maxlength="100" />

            <label for="age">Age (in years):</label>
            <input type="number" id="age" name="age" min="0" required />

            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="" disabled selected>Select gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label for="description">Description:</label>
            <textarea id="description" name="description" placeholder="Describe the pet..." required></textarea>

            <label for="image">Upload Image (Max 5MB, JPG/PNG/GIF):</label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.gif" required />

            <button type="submit">Add Pet</button>
        </form>
    </section>
</main>

<?php include 'footer.php'; ?>