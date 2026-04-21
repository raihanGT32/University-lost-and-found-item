<?php
session_start();
include 'db.php';

// ১. URL থেকে আইটেম ID নেওয়া
if (!isset($_GET['id'])) {
    header("Location: browse.php");
    exit();
}
$item_id = $_GET['id'];

// ২. কমেন্ট পোস্ট করার লজিক
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_comment'])) {
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please login to comment.'); window.location.href='login.php';</script>";
    } else {
        $user_id = $_SESSION['user_id'];
        $comment = $conn->real_escape_string($_POST['comment']);
        
        if(!empty($comment)){
            $conn->query("INSERT INTO comments (item_id, user_id, comment_text) VALUES ('$item_id', '$user_id', '$comment')");
            header("Location: item_details.php?id=$item_id");
            exit();
        }
    }
}

// ৩. আইটেম এবং মালিকের তথ্য আনা (JOIN Query)
$sql = "SELECT items.*, users.full_name, users.id as owner_id FROM items 
        JOIN users ON items.user_id = users.id 
        WHERE items.id = '$item_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Item not found.";
    exit();
}
$row = $result->fetch_assoc();

// ভেরিয়েবল সেটআপ
$img_src = $row['image'] ? $row['image'] : ''; 
$badge_color = ($row['type'] == 'lost') ? '#ef4444' : '#22c55e';
$icon_class = "fa-box-open";
if ($row['category'] == 'Electronics') $icon_class = "fa-mobile-screen";
if ($row['category'] == 'Documents') $icon_class = "fa-id-card";
if ($row['category'] == 'Accessories') $icon_class = "fa-glasses";

// বর্তমান ইউজার কি এই আইটেমের মালিক?
$is_owner = false;
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['owner_id']) {
    $is_owner = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['item_name']); ?> - Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="details-container">
        <div class="details-top">
            
            <div class="details-image">
                <?php if($img_src): ?>
                    <img src="<?php echo $img_src; ?>" alt="Item Image">
                <?php else: ?>
                    <i class="fa-solid <?php echo $icon_class; ?>" style="color: <?php echo $badge_color; ?>;"></i>
                <?php endif; ?>
            </div>

            <div class="details-info">
                <div class="details-title">
                    <?php echo htmlspecialchars($row['item_name']); ?>
                    <span class="badge" style="background:<?php echo $badge_color; ?>; color:white;">
                        <?php echo ucfirst($row['type']); ?>
                    </span>
                </div>

                <div class="details-row">
                    <strong>Posted By:</strong> <?php echo htmlspecialchars($row['full_name']); ?>
                </div>

                <div class="details-row">
                    <strong>Category:</strong> <?php echo htmlspecialchars($row['category']); ?>
                </div>

                <div class="details-row">
                    <strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?>
                </div>

                <div class="details-row">
                    <strong>Date:</strong> <?php echo date('d/m/Y', strtotime($row['event_date'])); ?>
                </div>

                <?php if (!$is_owner && isset($_SESSION['user_id'])): ?>
                    <a href="chat.php?user_id=<?php echo $row['owner_id']; ?>" class="btn-found" style="display:inline-block; margin-top:15px; background:#3b82f6; width:auto; padding:10px 25px;">
                        <i class="fa-solid fa-paper-plane"></i> Message Owner
                    </a>
                <?php elseif (!isset($_SESSION['user_id'])): ?>
                    <a href="login.php" class="btn-found" style="display:inline-block; margin-top:15px; background:#666; width:auto;">Login to Message</a>
                <?php endif; ?>

                <label class="details-desc-label">Description:</label>
                <div class="details-desc-text">
                    <?php echo nl2br(htmlspecialchars($row['description'])); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="comment-section">
        <form action="" method="POST" class="comment-form">
            <input type="text" name="comment" class="comment-input" placeholder="Write your comments......" required>
            <button type="submit" name="submit_comment" class="btn-post-comment">Post Comment</button>
            <div style="clear:both;"></div>
        </form>

        <div class="comment-list">
            <?php
            $com_sql = "SELECT c.*, u.full_name FROM comments c 
                        JOIN users u ON c.user_id = u.id 
                        WHERE c.item_id = '$item_id' 
                        ORDER BY c.created_at DESC";
            $com_res = $conn->query($com_sql);

            if ($com_res->num_rows > 0):
                while ($c_row = $com_res->fetch_assoc()):
            ?>
                <div class="single-comment">
                    <div class="comment-avatar"><i class="fa-solid fa-user"></i></div>
                    <div class="comment-content">
                        <h5><?php echo htmlspecialchars($c_row['full_name']); ?> <span>(<?php echo date('M d', strtotime($c_row['created_at'])); ?>)</span></h5>
                        <p><?php echo htmlspecialchars($c_row['comment_text']); ?></p>
                    </div>
                </div>
            <?php endwhile; else: ?>
                <p style="color:#777;">No comments yet.</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>