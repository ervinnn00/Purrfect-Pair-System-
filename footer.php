<?php
// This file closes the footer, body, html, and the database connection
?>
<footer>
    <p>© <?php echo date('Y'); ?> Pet Adoption System. All rights reserved.</p>
</footer>

</body>
</html>
<?php 
// Close the connection if it was successfully opened in header.php
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
} 
?>