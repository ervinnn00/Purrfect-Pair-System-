<?php
include 'db.php';
session_start();
// If already logged in, redirect to admin page
if (isset($_SESSION['admin_id'])) {
    header("Location: pets.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = 'Email and Password are required.';
    } else {
        // --- IMPORTANT ---
        // We will use a hardcoded check for this project as requested by your professor.
        // In a real-world app, you would fetch from the DB and use password_verify().
        
        $admin_email = 'admin@purrfect.com';
        $admin_pass = 'admin123'; // The password from your docs

        if ($email === $admin_email && $password === $admin_pass) {
            // Login successful
            // In a real app, you'd fetch the ID from the DB
            $_SESSION['admin_id'] = 1; 
            $_SESSION['admin_name'] = 'Admin';
            header("Location: pets.php"); // Redirect to the main admin page
            exit();
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$active_page = 'login';
include 'header.php';
?>

<style>
    .adopt-form input[type="email"],
    .adopt-form input[type="password"],
    .adopt-form input[type="text"],
    .adopt-form input[type="number"],
    .adopt-form input[type="date"],
    .adopt-form textarea,
    .adopt-form select {
        width: 100%;
        padding: 10px;
        box-sizing: border-box;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        margin-bottom: 20px;
    }
    
    .adopt-form label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
    }
    
    .adopt-form button[type="submit"] {
        margin-top: 10px;
    }
</style>

<main class="container">
    <section class="form-section login-form">
        <h2>Admin Login</h2>
        
        <?php if (!empty($error)): ?>
            <div class="form-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="adopt-form">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </section>
</main>

<?php include 'footer.php'; ?>