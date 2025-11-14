<?php
include 'db.php';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Safely get and trim all inputs
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pet = trim($_POST['pet_type'] ?? ''); 
    $message = trim($_POST['adoption_reason'] ?? '');

    // Server-side Validation
    if (empty($name) || empty($email) || empty($pet) || empty($message)) {
        die("Error: Required fields are missing. Please go back and fill out the form."); 
    }
    
    // Validate Email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid email format.");
    }
    
    // Validate phone (simple check for non-empty if required)
    if (empty($phone)) {
        $phone = 'N/A';
    }
    
    // Initial status is 'Pending'
    $status = 'Pending';

    // Prepare SQL and insert data (SECURE)
    // Note: status is explicitly included now
    $sql = "INSERT INTO registrations (full_name, email, phone, pet_type, adoption_reason, status)
            VALUES (?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssssss", $name, $email, $phone, $pet, $message, $status);

        if ($stmt->execute()) {
            // Redirect to thank you page
            header("Location: thankyou.php");
            $stmt->close();
            // Don't close connection here, let footer.php handle it
            exit();
        } else {
            echo "Database Insert Error: " . htmlspecialchars($stmt->error);
            $stmt->close();
        }

    } else {
        echo "SQL Prepare Failed: " . htmlspecialchars($conn->error);
    }
}
// Connection will be closed by footer.php
?>