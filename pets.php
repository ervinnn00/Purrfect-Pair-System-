<?php 
$active_page = 'admin';
include 'header.php'; 

// --- AUTHENTICATION CHECK ---
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
// --- END AUTH CHECK ---

$type = isset($_GET['type']) ? $_GET['type'] : 'All';
$result = null;
$error = '';

// --- 1. NEW: Handle Availability Toggle ---
if (isset($_GET['toggle_id']) && isset($_GET['new_status'])) {
    $pet_id = (int) $_GET['toggle_id'];
    $new_status = (int) $_GET['new_status']; // 1 (Available) or 0 (Adopted)
    
    $update_sql = "UPDATE pets SET available = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ii", $new_status, $pet_id);
    
    if ($stmt->execute()) {
        $stmt->close();
        // Redirect to prevent resubmission
        header("Location: pets.php?type=" . urlencode($type));
        exit;
    } else {
        $error = "Error updating availability: " . $stmt->error;
        $stmt->close();
    }
}
// --- END Handle Availability Toggle ---


// --- 2. Handle Deletion (ENHANCED: Adds file cleanup) ---
if (isset($_GET['delete'])) {
    $pet_id = (int) $_GET['delete'];
    
    // 2a. FETCH IMAGE URL
    $fetch_sql = "SELECT image_url FROM pets WHERE id = ?";
    $fetch_stmt = $conn->prepare($fetch_sql);
    $fetch_stmt->bind_param("i", $pet_id);
    $fetch_stmt->execute();
    $image_result = $fetch_stmt->get_result();
    
    if ($row = $image_result->fetch_assoc()) {
        $image_path = $row['image_url'];
        
        // 2b. DELETE FILE from server if it exists and is in the uploads directory
        if (file_exists($image_path) && is_file($image_path) && strpos($image_path, 'uploads/') === 0) {
            unlink($image_path);
        }
    }
    $fetch_stmt->close();
    
    // 2c. DELETE DATABASE RECORD
    $delete_sql = "DELETE FROM pets WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $pet_id);
    
    if ($stmt->execute()) {
        $stmt->close();
        // Redirect back to the same filter view
        header("Location: pets.php?type=" . urlencode($type));
        exit;
    } else {
        $error = "Error deleting pet: " . $stmt->error;
        $stmt->close();
    }
}
// --- END Handle Deletion ---


// --- 3. Handle Pet Display (Filtered) ---
$sql_where = "";
if ($type === 'All') {
    $sql_where = "1"; // Get all
} else if ($type === 'Other') {
    $sql_where = "species NOT IN ('Small Dog', 'Medium Dog', 'Large Dog', 'Cat')";
} else {
    // Use prepared statement for all other types
    $sql_where = "species = ?";
}

$sql = "SELECT * FROM pets WHERE $sql_where ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);

if ($stmt) {
    if ($type !== 'All' && $type !== 'Other') {
        $stmt->bind_param("s", $type);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $error = "Database error: Failed to prepare statement.";
}

$filter_types = ['All', 'Small Dog', 'Medium Dog', 'Large Dog', 'Cat', 'Other'];
?>

<main class="container" style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
    <div class="header-container" style="margin-left: 0; margin-right: 0;">
        <h2>Manage Pets</h2>
        <a href="add_pet.php" class="add-btn" style="margin-left: 1rem;">+ Add New Pet</a>
    </div>

    <div class="admin-filter-bar">
        <?php foreach ($filter_types as $filter): ?>
            <a href="pets.php?type=<?php echo urlencode($filter); ?>" 
               class="filter-btn <?php echo ($type === $filter) ? 'active' : ''; ?>">
               <?php echo htmlspecialchars($filter); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($error)): ?>
        <p class="no-records" style="color: red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <div class="pet-list" style="padding: 0;">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): 
                $is_available = (int)$row['available'] === 1;
                $status_text = $is_available ? 'Available' : 'ADOPTED';
                $status_class = $is_available ? 'status-available-admin' : 'status-adopted-admin';
                $toggle_link_text = $is_available ? 'Mark Adopted' : 'Mark Available';
                $new_status_value = $is_available ? 0 : 1; // Reverse the current status
                $toggle_btn_class = $is_available ? 'action-reject' : 'action-approve';
            ?>
                <div class="card">
                    <img class="pet-photo" src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" />
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><strong>Species:</strong> <?php echo htmlspecialchars($row['species']); ?></p>
                    <p><strong>Breed:</strong> <?php echo htmlspecialchars($row['breed']); ?></p>
                    <p><?php echo htmlspecialchars($row['age']); ?> yrs • <?php echo htmlspecialchars($row['gender']); ?></p>
                    
                    <p>
                        <strong>Status:</strong> 
                        <span class="status-badge <?php echo $status_class; ?>" style="position: static; margin-left: 5px;">
                            <?php echo $status_text; ?>
                        </span>
                    </p>
                    
                    <div class="delete-btn-container">
                        <a href="?type=<?php echo urlencode($type); ?>&toggle_id=<?php echo $row['id']; ?>&new_status=<?php echo $new_status_value; ?>" 
                            class="<?php echo $toggle_btn_class; ?>" 
                            style="display: block; width: 100%; text-align: center; margin-bottom: 0.5rem; padding: 0.6rem; border-radius: 30px; font-size: 1rem;">
                            <?php echo $toggle_link_text; ?>
                        </a>
                        
                        <a href="edit_pet.php?id=<?php echo $row['id']; ?>" class="action-approve" style="display: block; width: 100%; text-align: center; margin-bottom: 0.5rem; background-color: #5bc0de; color: white; padding: 0.6rem; border-radius: 30px;">
                            Edit Pet
                        </a>
                        <a href="?type=<?php echo urlencode($type); ?>&delete=<?php echo $row['id']; ?>" class="delete-btn" 
                            onclick="return confirm('Are you sure you want to delete <?php echo htmlspecialchars(addslashes($row['name'])); ?>?')">
                            Delete Pet
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-records">No <?php echo htmlspecialchars(strtolower($type)); ?> pets found.</p>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>