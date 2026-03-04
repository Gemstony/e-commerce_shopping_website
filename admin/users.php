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

// Get all users
$users_sql = "SELECT id, user_name, email, role, created_at FROM users ORDER BY created_at DESC";
$users_result = $conn->query($users_sql);

$users = [];
if($users_result->num_rows > 0) {
    while($row = $users_result->fetch_assoc()) {
        $users[] = $row;
    }
}

?>

<style>
.users-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.stat-number {
    font-size: 32px;
    font-weight: bold;
    color: #063970;
    margin-bottom: 8px;
}

.stat-label {
    font-size: 14px;
    color: #666;
    text-transform: uppercase;
}

.users-table {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.table-header {
    background: #f8f9fa;
    padding: 20px 25px;
    border-bottom: 1px solid #e9ecef;
}

.table-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin: 0;
}

.table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    -ms-overflow-style: -ms-autohiding-scrollbar;
}

.users-table {
    width: 100%;
    border-collapse: collapse;
    border-spacing: 0;
    display: block;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    -ms-overflow-style: -ms-autohiding-scrollbar;
}

.users-table table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

.users-table th {
    background: #063970;
    color: white;
    padding: 12px 8px;
    text-align: left;
    font-weight: 500;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
    border-bottom: 2px solid #045a6d;
}

.users-table td {
    padding: 12px 8px;
    border-bottom: 1px solid #e9ecef;
    font-size: 14px;
    vertical-align: middle;
    white-space: nowrap;
}

.users-table tr:hover {
    background: #f8f9fa;
}

/* Bootstrap-style responsive table */
@media screen and (max-width: 768px) {
    .table-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        -ms-overflow-style: -ms-autohiding-scrollbar;
    }
    
    .users-table {
        border: 0;
        display: block;
    }
    
    .users-table thead {
        display: none;
    }
    
    .users-table tbody {
        display: block;
    }
    
    .users-table tr {
        display: block;
        border: 1px solid #e9ecef;
        border-left: none;
        border-right: none;
        margin-bottom: 0;
        position: relative;
        padding-left: 0;
    }
    
    .users-table td {
        display: block;
        width: 100%;
        border: none;
        border-bottom: 1px solid #e9ecef;
        padding: 0;
        text-align: left;
        position: relative;
        padding-left: 0;
        min-height: 40px;
    }
    
    .users-table td:before {
        content: attr(data-label);
        position: absolute;
        top: 8px;
        left: 8px;
        width: auto;
        padding-right: 10px;
        white-space: nowrap;
        font-weight: 600;
        color: #333;
        background: #f8f9fa;
        padding: 8px 12px;
        border-radius: 4px;
        border: 1px solid #e9ecef;
    }
    
    .users-table td:last-child {
        border-bottom: none;
    }
    
    .user-info {
        display: block;
        padding: 8px 12px;
        background: #f8f9fa;
        border-radius: 4px;
        border: 1px solid #e9ecef;
        margin: 8px 0;
    }
    
    .user-name {
        display: block;
        font-weight: 500;
        color: #333;
        margin-bottom: 4px;
    }
    
    .user-email {
        display: block;
        color: #666;
        font-size: 12px;
    }
    
    .action-btns {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 8px;
        padding: 8px 12px;
        background: #f8f9fa;
        border-radius: 4px;
        border: 1px solid #e9ecef;
    }
    
    .btn-small {
        display: block;
        width: 100%;
        margin: 0;
        padding: 8px;
        text-align: center;
    }
}

.role-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.role-admin {
    background: #dc3545;
    color: white;
}

.role-user {
    background: #28a745;
    color: white;
}

.user-id {
    font-weight: 600;
    color: #063970;
}

.user-info {
    font-size: 13px;
}

.user-name {
    font-weight: 500;
    color: #333;
}

.user-email {
    color: #666;
    font-size: 12px;
}

.action-btns {
    display: flex;
    gap: 8px;
}

.btn-small {
    padding: 6px 12px;
    border: none;
    border-radius: 4px;
    font-size: 12px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.btn-edit {
    background: #063970;
    color: white;
}

.btn-edit:hover {
    background: #045a6d;
}

.btn-delete {
    background: #dc3545;
    color: white;
}

.btn-delete:hover {
    background: #c82333;
}

.btn-add {
    background: #28a745;
    color: white;
}

.btn-add:hover {
    background: #218838;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.empty-state h3 {
    color: #666;
    margin-bottom: 15px;
}

@media (max-width: 1024px) {
    .users-overview {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .users-overview {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .stat-card {
        padding: 20px 15px;
    }
    
    .stat-number {
        font-size: 28px;
    }
    
    .users-table th,
    .users-table td {
        padding: 10px 8px;
        font-size: 12px;
    }
    
    .users-table th {
        font-size: 11px;
    }
    
    .user-name {
        font-size: 12px;
    }
    
    .user-email {
        font-size: 10px;
    }
    
    .action-btns {
        flex-direction: column;
        gap: 4px;
    }
    
    .btn-small {
        padding: 8px 10px;
        font-size: 11px;
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .users-overview {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    
    .stat-card {
        padding: 15px 10px;
    }
    
    .stat-number {
        font-size: 24px;
    }
    
    .stat-label {
        font-size: 12px;
    }
    
    .users-table th,
    .users-table td {
        padding: 8px 5px;
        font-size: 11px;
    }
    
    .users-table th {
        font-size: 10px;
        padding: 6px 3px;
    }
    
    .table-header {
        padding: 15px 10px;
    }
    
    .table-title {
        font-size: 16px;
    }
    
    .user-id {
        font-size: 12px;
    }
    
    .user-name {
        font-size: 12px;
    }
    
    .user-email {
        font-size: 11px;
    }
}
</style>
    <section class="content">
    <!-- Users Overview -->
<div class="users-overview">
    <div class="stat-card">
        <div class="stat-number"><?php echo count($users); ?></div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">
            <?php 
            $admin_count = 0;
            foreach($users as $user) {
                if($user['role'] == 'admin') $admin_count++;
            }
            echo $admin_count;
            ?>
        </div>
        <div class="stat-label">Admin Users</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">
            <?php 
            $regular_count = 0;
            foreach($users as $user) {
                if($user['role'] == 'user') $regular_count++;
            }
            echo $regular_count;
            ?>
        </div>
        <div class="stat-label">Regular Users</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">
            <?php 
            $new_users_today = 0;
            $today = date('Y-m-d');
            foreach($users as $user) {
                if(date('Y-m-d', strtotime($user['created_at'])) == $today) {
                    $new_users_today++;
                }
            }
            echo $new_users_today;
            ?>
        </div>
        <div class="stat-label">New Today</div>
    </div>
</div>

<!-- Users Table -->
<div class="users-table">
    <div class="table-header">
        <h2 class="table-title">Users Management</h2>
        <a href="add_user.php" class="btn-small btn-add" style="float: right; margin-top: -10px;">
            <span>+</span> Add User
        </a>
    </div>
    
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th data-label="User ID">User ID</th>
                    <th data-label="Name">Name</th>
                    <th data-label="Email">Email</th>
                    <th data-label="Role">Role</th>
                    <th data-label="Joined Date">Joined Date</th>
                    <th data-label="Actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($users)): ?>
                    <?php foreach($users as $user): ?>
                    <tr>
                        <td data-label="User ID">#<?php echo $user['id']; ?></td>
                        <td data-label="Name">
                            <div class="user-info">
                                <div class="user-name"><?php echo htmlspecialchars($user['user_name']); ?></div>
                                <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                            </div>
                        </td>
                        <td data-label="Role">
                            <span class="role-badge role-<?php echo $user['role']; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td data-label="Joined Date"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                        <td data-label="Actions">
                            <div class="action-btns">
                                <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn-small btn-edit">
                                    <span>✏️</span> Edit
                                </a>
                                <?php if($user['role'] != 'admin'): ?>
                                <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Are you sure you want to delete this user?')">
                                    <span>🗑️</span> Delete
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty-state">
                            <h3>No users found</h3>
                            <p>When users register, they will appear here.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</section>
<?php
include 'layouts/bottom_layout.php';
?>