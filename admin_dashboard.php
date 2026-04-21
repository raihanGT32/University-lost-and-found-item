<?php
session_start();
include 'db.php';

// ১. এডমিন চেক
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// ২. ডিলিট লজিক
if (isset($_GET['delete_id'])) {
    $del_id = $_GET['delete_id'];
    $conn->query("DELETE FROM items WHERE id='$del_id'");
    $redirect_page = isset($_GET['from']) ? $_GET['from'] : 'overview';
    header("Location: admin_dashboard.php?page=$redirect_page");
    exit();
}

// ৩. স্ট্যাটাস পরিবর্তন
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status = $_GET['action'] == 'approve' ? 'approved' : 'rejected';
    $conn->query("UPDATE items SET status='$status' WHERE id=$id");
    header("Location: admin_dashboard.php?page=pending");
    exit();
}

// ৪. পরিসংখ্যান (Stats)
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_pending = $conn->query("SELECT COUNT(*) as count FROM items WHERE status='pending'")->fetch_assoc()['count'];
$total_lost = $conn->query("SELECT COUNT(*) as count FROM items WHERE type='lost'")->fetch_assoc()['count'];
$total_found = $conn->query("SELECT COUNT(*) as count FROM items WHERE type='found'")->fetch_assoc()['count'];

// ৫. পেজ হ্যান্ডলিং
$page = isset($_GET['page']) ? $_GET['page'] : 'overview';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - UniFinder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .status-pending { color: #3b82f6; font-weight: 600; }
        .status-approved { color: #22c55e; font-weight: 600; }
        .status-rejected { color: #ef4444; font-weight: 600; }
        .role-admin { color: #22c55e; font-weight: 700; }
        .role-user { color: #555; font-weight: 500; }
        .id-badge { background: #eee; padding: 5px 10px; border-radius: 5px; font-size: 13px; font-weight: 600; color: #666; }
        
        /* Total Card Special Style based on new design */
        .total-card-red {
            background-color: #ef233c; /* Bright Red */
            color: white;
            padding: 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
            width: 220px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(239, 35, 60, 0.3);
        }
        .total-card-red i { font-size: 28px; }
        .total-card-red h3 { font-size: 28px; font-weight: 700; margin: 0; line-height: 1; }
        .total-card-red p { font-size: 14px; margin: 0; opacity: 0.9; }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="admin-container">
        <aside class="sidebar">
            <div class="admin-profile">
                <i class="fa-solid fa-user-shield"></i>
                <h4>Admin Panel</h4>
                <p style="font-size: 12px; color: #aaa;">Control Center</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php?page=overview" class="<?php echo $page == 'overview' ? 'active' : ''; ?>"><i class="fa-solid fa-chart-pie"></i> Overview</a></li>
                <li>
                    <a href="admin_dashboard.php?page=pending" class="<?php echo $page == 'pending' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-hourglass-half"></i> Pending Requests 
                        <?php if($total_pending > 0) echo "<span style='background:orange; padding:2px 6px; border-radius:10px; font-size:10px; color:black; margin-left:5px;'>$total_pending</span>"; ?>
                    </a>
                </li>
                <li><a href="admin_dashboard.php?page=lost_items" class="<?php echo $page == 'lost_items' ? 'active' : ''; ?>"><i class="fa-solid fa-box-open"></i> Lost Item</a></li>
                <li><a href="admin_dashboard.php?page=found_items" class="<?php echo $page == 'found_items' ? 'active' : ''; ?>"><i class="fa-solid fa-magnifying-glass"></i> All Found Item</a></li>
                <li><a href="admin_dashboard.php?page=users" class="<?php echo $page == 'users' ? 'active' : ''; ?>"><i class="fa-solid fa-users"></i> Users Management</a></li>
                <li class="logout-link"><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a></li>
            </ul>
        </aside>

        <main class="main-content">
            
            <?php if ($page == 'overview'): ?>
                <h2 class="page-title">System Overview</h2>
                <div class="stats-grid">
                    <div class="stat-card bg-green"><i class="fa-solid fa-users"></i><div class="stat-info"><h3><?php echo $total_users; ?></h3><p>Total Users</p></div></div>
                    <div class="stat-card bg-orange"><i class="fa-solid fa-hourglass-start"></i><div class="stat-info"><h3><?php echo $total_pending; ?></h3><p>Pending</p></div></div>
                    <div class="stat-card bg-red"><i class="fa-solid fa-box-open"></i><div class="stat-info"><h3><?php echo $total_lost; ?></h3><p>Lost Item</p></div></div>
                    <div class="stat-card bg-blue"><i class="fa-solid fa-search"></i><div class="stat-info"><h3><?php echo $total_found; ?></h3><p>Found Item</p></div></div>
                </div>

                <h3 class="page-title">Recent All item Report</h3>
                <div class="table-container">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // FIX: Only fetching 'approved' items for Overview
                            $recent_sql = "SELECT * FROM items WHERE status='approved' ORDER BY created_at DESC LIMIT 5";
                            $recent_res = $conn->query($recent_sql);

                            if ($recent_res->num_rows > 0): 
                                while($row = $recent_res->fetch_assoc()):
                                    $img = $row['image'] ? $row['image'] : 'images/logo.png';
                            ?>
                            <tr>
                                <td><img src="<?php echo $img; ?>" class="item-img-sm"></td>
                                <td style="font-weight:600;"><?php echo htmlspecialchars($row['item_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['category']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            </tr>
                            <?php 
                                endwhile; 
                            else: 
                                echo "<tr><td colspan='4' style='text-align:center;'>No approved items to display.</td></tr>"; 
                            endif; 
                            ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($page == 'pending'): ?>
                <h2 class="page-title">Pending Request</h2>
                <div class="total-card-red" style="background:orange;">
                    <i class="fa-solid fa-hourglass-half"></i>
                    <div><h3><?php echo $total_pending; ?></h3><p>Pending</p></div>
                </div>
                <h3 class="page-title">Waiting for Approval</h3>
                <div class="table-container">
                    <table class="custom-table">
                        <thead><tr><th>Image</th><th>Item Name</th><th>Category</th><th>Date</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php
                            $res = $conn->query("SELECT * FROM items WHERE status='pending' ORDER BY created_at DESC");
                            if ($res->num_rows > 0): while($row = $res->fetch_assoc()):
                                $img = $row['image'] ? $row['image'] : 'images/logo.png';
                            ?>
                            <tr>
                                <td><img src="<?php echo $img; ?>" class="item-img-sm"></td>
                                <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['category']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['event_date'])); ?></td>
                                <td>
                                    <a href="admin_dashboard.php?action=approve&id=<?php echo $row['id']; ?>" class="btn-approve" onclick="return confirm('Approve?')">Approve</a>
                                    <a href="admin_dashboard.php?action=reject&id=<?php echo $row['id']; ?>" class="btn-reject" onclick="return confirm('Reject?')">Reject</a>
                                </td>
                            </tr>
                            <?php endwhile; else: echo "<tr><td colspan='5'>No pending requests.</td></tr>"; endif; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($page == 'lost_items'): ?>
                <h2 class="page-title">Lost Items Information</h2>
                <div class="total-card-red">
                    <i class="fa-solid fa-list-ul"></i>
                    <div><h3><?php echo $total_lost; ?></h3><p>Total</p></div>
                </div>
                <h3 class="page-title">Recent All item Report</h3>
                <div class="table-container">
                    <table class="custom-table">
                        <thead><tr><th>Image</th><th>Item Name</th><th>Status</th><th>Submit By</th><th>Date</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php
                            $sql = "SELECT items.*, users.full_name FROM items JOIN users ON items.user_id = users.id WHERE items.type='lost' ORDER BY items.created_at DESC";
                            $res = $conn->query($sql);
                            if ($res->num_rows > 0): while($row = $res->fetch_assoc()):
                                $img = $row['image'] ? $row['image'] : 'images/logo.png';
                                $status_class = $row['status'] == 'approved' ? 'status-approved' : ($row['status'] == 'pending' ? 'status-pending' : 'status-rejected');
                            ?>
                            <tr>
                                <td><img src="<?php echo $img; ?>" class="item-img-sm"></td>
                                <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                                <td class="<?php echo $status_class; ?>"><?php echo ucfirst($row['status']); ?></td>
                                <td style="color:#555; font-weight:500;"><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="#" class="action-icon edit-icon"><i class="fa-regular fa-pen-to-square"></i></a>
                                    <a href="admin_dashboard.php?delete_id=<?php echo $row['id']; ?>&from=lost_items" class="action-icon delete-icon" onclick="return confirm('Delete this item?')"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; else: echo "<tr><td colspan='6'>No lost items found.</td></tr>"; endif; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($page == 'found_items'): ?>
                <h2 class="page-title">Found Items Information</h2>
                <div class="total-card-red">
                    <i class="fa-solid fa-list-ul"></i>
                    <div><h3><?php echo $total_found; ?></h3><p>Total</p></div>
                </div>
                <h3 class="page-title">Recent All item Report</h3>
                <div class="table-container">
                    <table class="custom-table">
                        <thead><tr><th>Image</th><th>Item Name</th><th>Status</th><th>Submit By</th><th>Date</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php
                            $sql = "SELECT items.*, users.full_name FROM items JOIN users ON items.user_id = users.id WHERE items.type='found' ORDER BY items.created_at DESC";
                            $res = $conn->query($sql);
                            if ($res->num_rows > 0): while($row = $res->fetch_assoc()):
                                $img = $row['image'] ? $row['image'] : 'images/logo.png';
                                $status_class = $row['status'] == 'approved' ? 'status-approved' : ($row['status'] == 'pending' ? 'status-pending' : 'status-rejected');
                            ?>
                            <tr>
                                <td><img src="<?php echo $img; ?>" class="item-img-sm"></td>
                                <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                                <td class="<?php echo $status_class; ?>"><?php echo ucfirst($row['status']); ?></td>
                                <td style="color:#555; font-weight:500;"><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="#" class="action-icon edit-icon"><i class="fa-regular fa-pen-to-square"></i></a>
                                    <a href="admin_dashboard.php?delete_id=<?php echo $row['id']; ?>&from=found_items" class="action-icon delete-icon" onclick="return confirm('Delete this item?')"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; else: echo "<tr><td colspan='6'>No found items found.</td></tr>"; endif; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($page == 'users'): ?>
                <h2 class="page-title">Registered Users</h2>
                <div class="total-card-red" style="background:#f97316;">
                    <i class="fa-solid fa-users"></i>
                    <div><h3><?php echo $total_users; ?></h3><p>Total</p></div>
                </div>
                <div class="table-container">
                    <table class="custom-table">
                        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Joined Date</th><th>Role</th></tr></thead>
                        <tbody>
                            <?php
                            $res = $conn->query("SELECT * FROM users ORDER BY id ASC");
                            if ($res->num_rows > 0): while($row = $res->fetch_assoc()):
                            ?>
                            <tr>
                                <td><span class="id-badge">#<?php echo $row['id']; ?></span></td>
                                <td style="font-weight: 500;"><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td style="color: #666;"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td><?php echo ($row['role'] == 'admin') ? '<span class="role-admin">Admin</span>' : '<span class="role-user">User</span>'; ?></td>
                            </tr>
                            <?php endwhile; else: echo "<tr><td colspan='5'>No users found.</td></tr>"; endif; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </main>
    </div>

</body>
</html>