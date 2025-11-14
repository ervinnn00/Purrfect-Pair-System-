<?php
// Set the active page for the header
$active_page = 'check_status';
include 'header.php';

$email = isset($_GET['email']) ? trim($_GET['email']) : '';
$applications = []; // To store results
$error = '';

// Check if an email was submitted
if (!empty($email)) {
    // Validate the email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format. Please enter a valid email.";
    } else {
        // Securely query the database for applications matching this email
        // NOTE: The status field must be present in the registrations table.
        $stmt = $conn->prepare("SELECT * FROM registrations WHERE email = ? ORDER BY reg_date DESC");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Fetch all matching applications
            while ($row = $result->fetch_assoc()) {
                // Ensure the status field exists, defaulting to 'Pending' if not
                $row['status'] = $row['status'] ?? 'Pending'; 
                $applications[] = $row;
            }
        }
        $stmt->close();
    }
}
?>

<main class="container">
    <!-- Section 1: The search form -->
    <section class="form-section login-form" style="max-width: 500px;">
        <h2>Check Your Application Status</h2>
        <p style="text-align: center; margin-bottom: 1.5rem; color: #666;">
            Enter the email address you used to apply.
        </p>
        
        <form action="check_status.php" method="GET" class="adopt-form">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            
            <?php if (!empty($error)): ?>
                <div class="form-error" style="margin-top: 1rem;"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
                
            <button type="submit">Check Status</button>
        </form>
    </section>

    <!-- Section 2: The results (Now in Table Format) -->
    <section class="status-results">
        <?php if (!empty($email) && empty($error)): ?>
            
            <h3 style="text-align: center; margin-top: 2rem;">Application Results for <?php echo htmlspecialchars($email); ?></h3>

            <?php if (!empty($applications)): ?>
                <div class="table-container" style="max-width: 900px; margin: 0 auto;">
                    <table class="admin-container">
                        <thead>
                            <tr>
                                <th>Pet Name</th>
                                <th>Submitted Date</th>
                                <th>Status</th>
                                <th>Applicant</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($app['pet_type']); ?></strong></td>
                                    <td><?php echo date('M d, Y', strtotime($app['reg_date'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower(htmlspecialchars($app['status'])); ?>">
                                            <?php echo htmlspecialchars($app['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($app['full_name']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <p style="text-align: center; margin-top: 1.5rem; color: #777;">
                    Please contact us if you need more details about your application status.
                </p>
            <?php endif; ?>

        <?php endif; ?>
    </section>
</main>

<?php include 'footer.php'; ?>