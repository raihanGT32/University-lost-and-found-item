<?php
session_start();
include 'db.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$page = isset($_GET['page']) ? $_GET['page'] : 'overview';

if (isset($_GET['delete_id'])) {
    $del_id = $_GET['delete_id'];
    $conn->query("DELETE FROM items WHERE id='$del_id' AND user_id='$user_id'"); // শুধু নিজের আইটেম ডিলিট করতে পারবে
    header("Location: user_dashboard.php?page=overview");
}


$pass_msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    

    $sql = "SELECT password FROM users WHERE id='$user_id'";
    $res = $conn->query($sql);
    $row = $res->fetch_assoc();
    
    if (password_verify($current_pass, $row['password'])) {
        $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$new_hash' WHERE id='$user_id'");
        $pass_msg = "<p style='color:green;'>Password Updated Successfully!</p>";
    } else {
        $pass_msg = "<p style='color:red;'>Incorrect Current Password!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - UniFinder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="admin-container">
        
        <aside class="user-sidebar">
            <div class="user-profile-section">
                <i class="fa-regular fa-user"></i>
                <h3><?php echo htmlspecialchars($user_name); ?></h3>
                <p style="font-size: 12px; opacity: 0.8;">User Dashboard</p>
            </div>
            
            <ul class="user-menu-list">
                <li>
                    <a href="user_dashboard.php?page=overview" class="<?php echo $page == 'overview' ? 'active-link' : ''; ?>">
                        <i class="fa-solid fa-chart-simple"></i> Overview
                    </a>
                </li>
                <li>
                    <a href="user_dashboard.php?page=myitem" class="<?php echo $page == 'myitem' ? 'active-link' : ''; ?>">
                        <i class="fa-solid fa-box-archive"></i> My item
                    </a>
                </li>
                <li>
                    <a href="user_dashboard.php?page=settings" class="<?php echo $page == 'settings' ? 'active-link' : ''; ?>">
                        <i class="fa-solid fa-lock"></i> Settings
                    </a>
                </li>
                <li style="margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1);">
                    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a>
                </li>
            </ul>
        </aside>

        <main class="main-content">

            <?php if ($page == 'overview'): 
                // Stats Query
                $my_lost = $conn->query("SELECT COUNT(*) as c FROM items WHERE user_id='$user_id' AND type='lost'")->fetch_assoc()['c'];
                $my_found = $conn->query("SELECT COUNT(*) as c FROM items WHERE user_id='$user_id' AND type='found'")->fetch_assoc()['c'];
            ?>
                <h2 class="page-title">My Dashboard</h2>
                
                <div class="stats-grid">
                    <div class="card-lost" style="width: 280px;">
                        <i class="fa-solid fa-bars-progress" style="font-size: 30px;"></i>
                        <div>
                            <h2 style="margin:0; font-size: 32px;"><?php echo $my_lost; ?></h2>
                            <p style="margin:0;">Items Reported Lost</p>
                        </div>
                    </div>
                    <div class="card-found" style="width: 280px;">
                        <i class="fa-solid fa-magnifying-glass" style="font-size: 30px;"></i>
                        <div>
                            <h2 style="margin:0; font-size: 32px;"><?php echo $my_found; ?></h2>
                            <p style="margin:0;">Items Reported Found</p>
                        </div>
                    </div>
                </div>

                <h3 class="page-title" style="margin-top: 30px;">Recent All item Report</h3>
                <div class="table-container">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Item Name</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent_sql = "SELECT * FROM items WHERE user_id='$user_id' ORDER BY created_at DESC LIMIT 5";
                            $res = $conn->query($recent_sql);
                            if ($res->num_rows > 0):
                                while ($row = $res->fetch_assoc()):
                                    $img = $row['image'] ? $row['image'] : 'images/logo.png';
                            ?>
                            <tr>
                                <td><img src="<?php echo $img; ?>" class="item-img-sm"></td>
                                <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                                <td style="color: <?php echo $row['type']=='lost'?'red':'green'; ?>; font-weight:bold;">
                                    <?php echo ucfirst($row['type']); ?>
                                </td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="edit_item.php?id=<?php echo $row['id']; ?>" class="action-icon edit-icon"><i class="fa-regular fa-pen-to-square"></i></a>
                                    <a href="user_dashboard.php?delete_id=<?php echo $row['id']; ?>" class="action-icon delete-icon" onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; else: echo "<tr><td colspan='5'>No items reported yet.</td></tr>"; endif; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($page == 'myitem'): ?>
                
                <h2 class="page-title">Recent All item Report</h2>
                <div class="table-container">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Item Name</th>
                                <th>Type</th>
                                <th>Submit Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $all_sql = "SELECT * FROM items WHERE user_id='$user_id' ORDER BY created_at DESC";
                            $res = $conn->query($all_sql);
                            if ($res->num_rows > 0):
                                while ($row = $res->fetch_assoc()):
                                    $img = $row['image'] ? $row['image'] : 'images/logo.png';
                                    $status_class = 'status-pending';
                                    if($row['status'] == 'approved') $status_class = 'status-approved';
                                    if($row['status'] == 'rejected') $status_class = 'status-rejected';
                            ?>
                            <tr>
                                <td><img src="<?php echo $img; ?>" class="item-img-sm"></td>
                                <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                                <td style="color: <?php echo $row['type']=='lost'?'red':'green'; ?>; font-weight:bold;">
                                    <?php echo ucfirst($row['type']); ?>
                                </td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td class="<?php echo $status_class; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </td>
                            </tr>
                            <?php endwhile; else: echo "<tr><td colspan='5'>No items found.</td></tr>"; endif; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($page == 'settings'): ?>
                
                <h2 class="page-title">Security Settings</h2>
                <div style="background:white; padding:30px; border-radius:10px; max-width:600px;">
                    <?php echo $pass_msg; ?>
                    <form method="POST">
                        <label>Current Password</label>
                        <div class="input-group">
                            <i class="fa-solid fa-key"></i>
                            <input type="password" name="current_password" class="settings-input" placeholder="Enter Current Password" required style="border:none; padding-left:40px;">
                        </div>

                        <label>New Password</label>
                        <div class="input-group">
                            <i class="fa-solid fa-key"></i>
                            <input type="password" name="new_password" class="settings-input" placeholder="Enter New Password" required style="border:none; padding-left:40px;">
                        </div>

                        <button type="submit" name="update_password" class="btn-found" style="border:none; cursor:pointer;">Update Password</button>
                    </form>
                </div>

            <?php endif; ?>

        </main>
    </div>

</body>
</html>