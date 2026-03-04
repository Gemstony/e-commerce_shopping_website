<?php
include '../config/config.php';
include 'layouts/top_layout.php';

// Display session messages
if(isset($_SESSION['success'])) {
    echo '<div style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center;">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}

if(isset($_SESSION['error'])) {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center;">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}

$user_id = intval($_GET['id']);

if(empty($user_id)){
    $_SESSION['error'] = "User ID is required";
    header("Location: users.php");
    die;
}

// Get user details
$sql = "SELECT id, user_name, email, role FROM users WHERE id = '$user_id' LIMIT 1";
$result = $conn->query($sql);

if($result->num_rows == 0) {
    $_SESSION['error'] = "User not found";
    header("Location: users.php");
    die;
}

$user = $result->fetch_assoc();

// Prevent deletion of admin users
if($user['role'] == 'admin') {
    $_SESSION['error'] = "Cannot delete admin users";
    header("Location: users.php");
    die;
}

// Check if user has orders
$orders_sql = "SELECT COUNT(*) as order_count FROM orders WHERE user_id = '$user_id'";
$orders_result = $conn->query($orders_sql);
$orders_row = $orders_result->fetch_assoc();
$order_count = $orders_row['order_count'];

?>

<style>
.delete-container {
    max-width: 500px;
    margin: 50px auto;
    background: #ffffff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 2px 20px rgba(0,0,0,0.1);
    text-align: center;
}

.delete-icon {
    font-size: 64px;
    color: #dc3545;
    margin-bottom: 20px;
}

.delete-title {
    font-size: 24px;
    font-weight: 600;
    color: #333;
    margin-bottom: 15px;
}

.delete-message {
    font-size: 16px;
    color: #666;
    margin-bottom: 10px;
    line-height: 1.5;
}

.user-details {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin: 20px 0;
    text-align: left;
}

.user-detail {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e9ecef;
}

.user-detail:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.user-detail-label {
    font-weight: 600;
    color: #333;
}

.user-detail-value {
    color: #666;
}

.warning-box {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    color: #856404;
    padding: 15px;
    border-radius: 6px;
    margin: 20px 0;
    font-size: 14px;
}

.action-buttons {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.btn {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: all 0.3s;
}

.btn-danger {
    background-color: #dc3545;
    color: white;
}

.btn-danger:hover {
    background-color: #c82333;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

@media (max-width: 768px) {
    .delete-container {
        margin: 20px;
        padding: 20px;
    }
    
    .delete-title {
        font-size: 20px;
    }
    
    .delete-message {
        font-size: 14px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        margin-bottom: 10px;
    }
}
</style>

<section class="content">
    <div class="delete-container">
        <div class="delete-icon">🗑️</div>
        <h2 class="delete-title">Delete User</h2>
        <p class="delete-message">Are you sure you want to delete this user?</p>
        
        <div class="user-details">
            <div class="user-detail">
                <span class="user-detail-label">User ID:</span>
                <span class="user-detail-value">#<?php echo $user['id']; ?></span>
            </div>
            <div class="user-detail">
                <span class="user-detail-label">Name:</span>
                <span class="user-detail-value"><?php echo htmlspecialchars($user['user_name']); ?></span>
            </div>
            <div class="user-detail">
                <span class="user-detail-label">Email:</span>
                <span class="user-detail-value"><?php echo htmlspecialchars($user['email']); ?></span>
            </div>
            <div class="user-detail">
                <span class="user-detail-label">Role:</span>
                <span class="user-detail-value"><?php echo ucfirst($user['role']); ?></span>
            </div>
            <div class="user-detail">
                <span class="user-detail-label">Orders:</span>
                <span class="user-detail-value"><?php echo $order_count; ?> orders</span>
            </div>
        </div>
        
        <?php if($order_count > 0): ?>
        <div class="warning-box">
            <strong>⚠️ Warning:</strong> This user has <?php echo $order_count; ?> order(s) associated with their account. Deleting this user may affect order history and reporting.
        </div>
        <?php endif; ?>
        
        <form action="../controller/user_controller.php" method="POST">
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
            <input type="hidden" name="action" value="delete">
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-danger" onclick="return confirm('This action cannot be undone. Are you absolutely sure?')">
                    Delete User
                </button>
                <a href="users.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</section>

<?php
include 'layouts/bottom_layout.php';
?>
