<?php
include 'db.php';

// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$active_page = 'wall';
$error = '';

// Check if user is admin
$is_admin = isset($_SESSION['admin_id']);

// Fetch adopted pets (available = 0 means adopted)
$adopted_pets = [];
$pets_query = "SELECT id, name FROM pets WHERE available = 0 ORDER BY name ASC";
$pets_result = $conn->query($pets_query);
if ($pets_result && $pets_result->num_rows > 0) {
    while ($pet = $pets_result->fetch_assoc()) {
        $adopted_pets[] = $pet;
    }
}

// Handle new post (text + optional image) - ONLY for non-admin users
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$is_admin && (isset($_POST['content']) || isset($_FILES['image']))) {
    $content = trim($_POST['content'] ?? '');
    $username = trim($_POST['username'] ?? 'Anonymous');
    $pet_id = intval($_POST['pet_id'] ?? 0);
    $imagePath = null;

    // Validate username
    if (empty($username)) {
        $username = 'Anonymous';
    }

    // Validate that the pet is adopted
    if ($pet_id <= 0) {
        $error = "Please select a pet from the adopted list.";
    } else {
        $stmt = $conn->prepare("SELECT id, name FROM pets WHERE id = ? AND available = 0");
        $stmt->bind_param("i", $pet_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $error = "Invalid pet selection. Please select an adopted pet.";
            $stmt->close();
        } else {
            $pet_data = $result->fetch_assoc();
            $pet_name = $pet_data['name'];
            $stmt->close();
        }
    }

    if (empty($error) && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $maxSize = 2 * 1024 * 1024;
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

            $fileTmp  = $_FILES['image']['tmp_name'];
            $fileType = mime_content_type($fileTmp);
            $fileSize = $_FILES['image']['size'];
            $origName = basename($_FILES['image']['name']);

            if (!in_array($fileType, $allowedTypes)) {
                $error = "Unsupported image type. Use JPG, PNG, GIF or WEBP.";
            } elseif ($fileSize > $maxSize) {
                $error = "Image too large. Maximum 2 MB.";
            } else {
                $safeName = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", $origName);
                $targetDir = "uploads/wall/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                $targetPath = $targetDir . $safeName;
                if (move_uploaded_file($fileTmp, $targetPath)) {
                    $imagePath = $targetPath;
                } else {
                    $error = "Failed to move uploaded file.";
                }
            }
        } else {
            $error = "File upload error (code: " . $_FILES['image']['error'] . ").";
        }
    }

    if (empty($error) && empty($content) && empty($imagePath)) {
        $error = "Post must contain text or an image.";
    }

    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO wall_posts (username, pet_id, pet_name, content, image) VALUES (?, ?, ?, ?, ?)");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("sisss", $username, $pet_id, $pet_name, $content, $imagePath);
        $stmt->execute();
        $stmt->close();
        header("Location: wall.php");
        exit();
    }
}

// Delete post (ADMIN ONLY)
if (isset($_GET['delete_post']) && $is_admin) {
    $postId = intval($_GET['delete_post']);
    
    $stmt = $conn->prepare("SELECT image FROM wall_posts WHERE id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $stmt->bind_result($imageName);
    if ($stmt->fetch()) {
        $stmt->close();
        
        $del = $conn->prepare("DELETE FROM wall_posts WHERE id = ?");
        $del->bind_param("i", $postId);
        $del->execute();
        $del->close();
        
        if (!empty($imageName) && file_exists($imageName)) {
            @unlink($imageName);
        }
    } else {
        $stmt->close();
    }
    header("Location: wall.php");
    exit();
}

// Fetch posts
$query = "SELECT id, username, pet_name, content, created_at, image
          FROM wall_posts
          ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
if ($stmt === false) {
    die("Error preparing post query: " . $conn->error);
}
$stmt->execute();
$result = $stmt->get_result();

include 'header.php';
?>

<style>
    .wall-container {
        max-width: 800px;
        margin: 2rem auto;
        padding: 0 1rem;
    }
    
    .wall-header {
        text-align: center;
        color: #ff6f61;
        margin-bottom: 2rem;
        font-size: 2.5rem;
    }
    
    .wall-description {
        text-align: center;
        color: #666;
        margin-bottom: 2rem;
        font-size: 1.1rem;
    }
    
    .new-post {
        background: #fff;
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .new-post label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #444;
    }
    
    .new-post input[type="text"],
    .new-post select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid #ddd;
        border-radius: 10px;
        font-family: 'Montserrat', sans-serif;
        font-size: 1rem;
        margin-bottom: 1rem;
        background: #fdfdfd;
    }
    
    .new-post input[type="text"]:focus,
    .new-post select:focus {
        border-color: #ff6f61;
        outline: none;
        background: #fff;
    }
    
    .new-post textarea {
        width: 100%;
        min-height: 100px;
        padding: 1rem;
        border: 1.5px solid #ddd;
        border-radius: 10px;
        font-family: 'Montserrat', sans-serif;
        font-size: 1rem;
        resize: vertical;
        margin-bottom: 1rem;
        background: #fdfdfd;
    }
    
    .new-post textarea:focus {
        border-color: #ff6f61;
        outline: none;
        background: #fff;
    }
    
    .new-post input[type="file"] {
        margin-bottom: 1rem;
        display: block;
    }
    
    .new-post button {
        background-color: #ff6f61;
        color: white;
        padding: 0.75rem 2rem;
        border: none;
        border-radius: 30px;
        font-weight: 700;
        cursor: pointer;
        font-size: 1rem;
        transition: background-color 0.3s ease;
    }
    
    .new-post button:hover {
        background-color: #e65c53;
    }
    
    .admin-notice {
        background: #e8f4f8;
        color: #31708f;
        padding: 1.5rem;
        border-radius: 10px;
        text-align: center;
        border: 1px solid #bee5eb;
        margin-bottom: 2rem;
    }
    
    .posts-section h2 {
        color: #ff6f61;
        margin-bottom: 1.5rem;
        text-align: center;
    }
    
    .post {
        background: #fff;
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .post-header {
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #ffe6e1;
    }
    
    .post-header .pet-name {
        color: #ff6f61;
        font-size: 1.2rem;
        font-weight: 700;
    }
    
    .post-content {
        font-size: 1rem;
        line-height: 1.6;
        color: #333;
        margin-bottom: 1rem;
    }
    
    .post-image {
        text-align: center;
        margin: 1rem 0;
    }
    
    .post-image img {
        max-width: 100%;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .post-meta {
        font-size: 0.85rem;
        color: #666;
        border-top: 1px solid #eee;
        padding-top: 0.75rem;
        margin-top: 0.75rem;
    }
    
    .post-meta strong {
        color: #ff6f61;
    }
    
    .admin-delete-btn {
        display: inline-block;
        margin-left: 1rem;
        padding: 0.4rem 1rem;
        background-color: #e74c3c;
        color: white;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }
    
    .admin-delete-btn:hover {
        background-color: #c0392b;
    }
    
    .no-posts {
        text-align: center;
        color: #666;
        padding: 2rem;
        background: #fff;
        border-radius: 10px;
    }
    
    .error-msg {
        background: #ffe6e1;
        color: red;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        border: 1px solid red;
        text-align: center;
    }
    
    .no-adopted-pets {
        background: #fff3cd;
        color: #856404;
        padding: 1.5rem;
        border-radius: 10px;
        text-align: center;
        border: 1px solid #ffeaa7;
        margin-bottom: 2rem;
    }
</style>

<main class="wall-container">

    <?php if (!empty($error)): ?>
        <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if ($is_admin): ?>
        <!-- Admin notice - no post form -->
        <div class="admin-notice">
            <p><strong>Admin View</strong></p>
            <p>You are logged in as admin. You can moderate posts below but cannot create new posts.</p>
        </div>
    <h1 class="wall-header">🐾 Purrfect Pair Wall</h1>
    <p class="wall-description">Share updates about your adopted pets with the community!</p>
    <?php elseif (count($adopted_pets) > 0): ?>
        <!-- Regular user post form -->
        <section class="new-post">
            <form method="POST" enctype="multipart/form-data">
                <label for="username">Your Name (optional):</label>
                <input type="text" id="username" name="username" placeholder="Anonymous" maxlength="50">
                
                <label for="pet_id">Select Your Adopted Pet: <span style="color: red;">*</span></label>
                <select id="pet_id" name="pet_id" required>
                    <option value="" disabled selected>Choose a pet...</option>
                    <?php foreach ($adopted_pets as $pet): ?>
                        <option value="<?php echo $pet['id']; ?>"><?php echo htmlspecialchars($pet['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                
                <label for="content">Share Your Update:</label>
                <textarea id="content" name="content" placeholder="Tell us about your experience with your adopted pet! 🐶🐱" maxlength="999999" required></textarea>
                
                <label for="image">Add a Photo (optional):</label>
                <input type="file" id="image" name="image" accept="image/*">
                
                <button type="submit">Post Update</button>
            </form>
        </section>
    <?php else: ?>
        <div class="no-adopted-pets">
            <p><strong>No adopted pets available yet!</strong></p>
            <p>Posts can only be made about pets that have been adopted. Check back later!</p>
        </div>
    <?php endif; ?>

    <div class="posts-section">
        <h2>Community Updates</h2>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $formattedTime = date('M d, Y H:i', strtotime($row['created_at']));
                
                echo "<div class='post'>";
                echo "<div class='post-header'>";
                echo "<span class='pet-name'>🐾 " . htmlspecialchars($row['pet_name']) . "</span>";
                echo "</div>";
                
                if (!empty($row['content'])) {
                    echo "<p class='post-content'>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
                }
                if (!empty($row['image']) && file_exists($row['image'])) {
                    echo "<div class='post-image'><img src='" . htmlspecialchars($row['image']) . "' alt='Post image'></div>";
                }
                echo "<div class='post-meta'>";
                echo "<span>Posted by <strong>" . htmlspecialchars($row['username']) . "</strong> on " . $formattedTime . "</span>";
                
                // Show delete button ONLY for admin
                if ($is_admin) {
                    echo "<a href='wall.php?delete_post=" . $row['id'] . "' class='admin-delete-btn' onclick=\"return confirm('Are you sure you want to delete this post?');\">Delete Post</a>";
                }
                
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<p class='no-posts'>No posts yet. Be the first to share your adoption story!</p>";
        }
        $stmt->close();
        ?>
    </div>
</main>

<?php include 'footer.php'; ?>