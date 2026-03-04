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

$sql = "SELECT id, user_name, email, role FROM users WHERE id = '$user_id' LIMIT 1";
$result = $conn->query($sql);

if($result->num_rows == 0) {
    $_SESSION['error'] = "User not found";
    header("Location: users.php");
    die;
}

$user = $result->fetch_assoc();

?>

<style>
.user-form {
    max-width: 600px;
    margin: 30px auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-title {
    font-size: 24px;
    font-weight: 600;
    color: #063970;
    margin-bottom: 25px;
    text-align: center;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #063970;
    box-shadow: 0 0 0 3px rgba(6, 57, 112, 0.1);
}

.btn {
    width: 100%;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn-primary {
    background-color: #063970;
    color: white;
}

.btn-primary:hover {
    background-color: #045a6d;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
    margin-left: 10px;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

@media (max-width: 768px) {
    .user-form {
        margin: 20px;
        padding: 20px;
    }
    
    .form-title {
        font-size: 20px;
    }
    
    .form-group input,
    .form-group select {
        padding: 10px 12px;
        font-size: 14px;
    }
    
    .btn {
        padding: 10px 15px;
        font-size: 14px;
    }
}
</style>

<section class="content">
    <div class="user-form">
        <h2 class="form-title">Edit User</h2>
        
        <form action="../controller/user_controller.php" method="POST">
            <div class="form-group">
                <label for="user_name">Full Name</label>
                <input type="text" id="user_name" name="user_name" required value="<?php echo htmlspecialchars($user['user_name']); ?>" placeholder="Enter user's full name">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($user['email']); ?>" placeholder="Enter email address">
            </div>
            
            <div class="form-group">
                <label for="role">User Role</label>
                <select id="role" name="role" required>
                    <option value="">Select Role</option>
                    <option value="customer" <?php echo ($user['role'] == 'customer') ? 'selected' : ''; ?>>Customer</option>
                    <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Administrator</option>
                </select>
            </div>
            
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
            <input type="hidden" name="action" value="edit">
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">Update User</button>
                <a href="users.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</section>

<?php
include 'layouts/bottom_layout.php';
?>
