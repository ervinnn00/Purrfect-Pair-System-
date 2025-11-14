<?php
$active_page = 'admin_requests';
include 'header.php';

// --- AUTHENTICATION CHECK ---
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
// --- END AUTH CHECK ---

$error = '';
$success = '';

// --- Handle Status Update ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    $allowed_actions = ['Approve', 'Reject', 'Pending'];

    if (in_array($action, $allowed_actions)) {
        $stmt = $conn->prepare("UPDATE registrations SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $action, $id);
        if ($stmt->execute()) {
            $success = "Registration status updated successfully.";
            // Prevent re-submitting the action on refresh
            header("Location: admin_requests.php"); 
            exit();
        } else {
            $error = "Failed to update status.";
        }
        $stmt->close();
    }
}

// --- Fetch All Registrations ---
$result = $conn->query("SELECT * FROM registrations ORDER BY reg_date DESC");
?>

<style>
    .admin-requests-container {
        max-width: 1400px;
        margin: 2rem auto;
        padding: 0 2rem;
    }
    
    .page-header {
        background: linear-gradient(135deg, #ff6f61 0%, #ff8577 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(255, 111, 97, 0.2);
    }
    
    .page-header h1 {
        margin: 0;
        font-size: 2rem;
        font-weight: 700;
    }
    
    .page-header p {
        margin: 0.5rem 0 0 0;
        opacity: 0.95;
        font-size: 1rem;
    }
    
    .alert-box {
        padding: 1rem 1.5rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        animation: slideIn 0.3s ease;
    }
    
    @keyframes slideIn {
        from {
            transform: translateY(-10px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .alert-box::before {
        content: "✓";
        font-size: 1.5rem;
        font-weight: bold;
    }
    
    .alert-error::before {
        content: "✕";
    }
    
    .requests-table-wrapper {
        background: white;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    
    .requests-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .requests-table thead {
        background: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }
    
    .requests-table th {
        padding: 1.25rem 1rem;
        text-align: left;
        font-weight: 700;
        color: #495057;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .requests-table tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: all 0.2s ease;
    }
    
    .requests-table tbody tr:hover {
        background: #f8f9fa;
        transform: scale(1.002);
    }
    
    .requests-table td {
        padding: 1.25rem 1rem;
        vertical-align: top;
        font-size: 0.9rem;
        color: #333;
    }
    
    .applicant-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .applicant-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #ff6f61, #ff8577);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    
    .applicant-name {
        font-weight: 600;
        color: #2c3e50;
    }
    
    .contact-info {
        font-size: 0.85rem;
        color: #666;
    }
    
    .contact-info a {
        color: #ff6f61;
        text-decoration: none;
    }
    
    .contact-info a:hover {
        text-decoration: underline;
    }
    
    .pet-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        background: #fff3cd;
        color: #856404;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }
    
    .reason-text {
        max-width: 300px;
        line-height: 1.5;
        color: #555;
    }
    
    .status-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        text-align: center;
        min-width: 90px;
    }
    
    .status-pending {
        background: #fff3cd;
        color: #856404;
    }
    
    .status-approve {
        background: #d4edda;
        color: #155724;
    }
    
    .status-reject {
        background: #f8d7da;
        color: #721c24;
    }
    
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .btn-action {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        text-align: center;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }
    
    .btn-approve {
        background: #28a745;
        color: white;
    }
    
    .btn-approve:hover {
        background: #218838;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
    }
    
    .btn-reject {
        background: #dc3545;
        color: white;
    }
    
    .btn-reject:hover {
        background: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
    }
    
    .btn-pending {
        background: #ffc107;
        color: #212529;
    }
    
    .btn-pending:hover {
        background: #e0a800;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(255, 193, 7, 0.3);
    }
    
    .no-requests {
        text-align: center;
        padding: 4rem 2rem;
        color: #6c757d;
    }
    
    .no-requests-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    .no-requests-text {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .date-badge {
        display: inline-block;
        padding: 0.3rem 0.6rem;
        background: #e9ecef;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
        color: #495057;
    }
    
    @media (max-width: 1200px) {
        .requests-table {
            font-size: 0.85rem;
        }
        
        .requests-table th,
        .requests-table td {
            padding: 1rem 0.75rem;
        }
    }
    
    @media (max-width: 768px) {
        .admin-requests-container {
            padding: 0 1rem;
        }
        
        .page-header {
            padding: 1.5rem;
        }
        
        .page-header h1 {
            font-size: 1.5rem;
        }
        
        .requests-table-wrapper {
            overflow-x: auto;
        }
        
        .requests-table {
            min-width: 900px;
        }
    }
</style>

<main class="admin-requests-container">
    <div class="page-header">
        <h1>📋 Manage Adoption Requests</h1>
        <p>Review and process adoption applications from potential pet parents</p>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert-box alert-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($error)): ?>
        <div class="alert-box alert-error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="requests-table-wrapper">
        <table class="requests-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Applicant</th>
                    <th>Contact</th>
                    <th>Pet Interested</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <span class="date-badge">
                                    <?php echo date('M d, Y', strtotime($row['reg_date'])); ?>
                                </span>
                            </td>
                            <td>
                                <div class="applicant-info">
                                    <div class="applicant-avatar">
                                        <?php echo strtoupper(substr($row['full_name'], 0, 1)); ?>
                                    </div>
                                    <span class="applicant-name">
                                        <?php echo htmlspecialchars($row['full_name']); ?>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="contact-info">
                                    <div>📧 <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>">
                                        <?php echo htmlspecialchars($row['email']); ?>
                                    </a></div>
                                    <div>📱 <?php echo htmlspecialchars($row['phone']); ?></div>
                                </div>
                            </td>
                            <td>
                                <span class="pet-badge">
                                    🐾 <?php echo htmlspecialchars($row['pet_type']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="reason-text">
                                    <?php echo htmlspecialchars(substr($row['adoption_reason'], 0, 100)); ?>
                                    <?php if (strlen($row['adoption_reason']) > 100) echo '...'; ?>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower(htmlspecialchars($row['status'])); ?>">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="?id=<?php echo $row['id']; ?>&action=Approve" 
                                       class="btn-action btn-approve"
                                       onclick="return confirm('Approve this adoption request?');">
                                        ✓ Approve
                                    </a>
                                    <a href="?id=<?php echo $row['id']; ?>&action=Reject" 
                                       class="btn-action btn-reject"
                                       onclick="return confirm('Reject this adoption request?');">
                                        ✕ Reject
                                    </a>
                                    <a href="?id=<?php echo $row['id']; ?>&action=Pending" 
                                       class="btn-action btn-pending"
                                       onclick="return confirm('Set this request to pending?');">
                                        ⏳ Pending
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">
                            <div class="no-requests">
                                <div class="no-requests-icon">📭</div>
                                <div class="no-requests-text">No adoption requests yet</div>
                                <p>New applications will appear here when submitted</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include 'footer.php'; ?>