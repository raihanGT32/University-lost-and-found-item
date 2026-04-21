<?php
session_start();
include 'db.php';

// ১. লগইন চেক
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ২. URL থেকে ID নেওয়া এবং ভ্যালিডেশন
if (!isset($_GET['id'])) {
    header("Location: user_dashboard.php");
    exit();
}

$item_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$message = "";

// ৩. সিকিউরিটি চেক: আইটেমটি কি আসলেই এই ইউজারের?
$sql = "SELECT * FROM items WHERE id = '$item_id' AND user_id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<script>alert('You do not have permission to edit this item!'); window.location.href='user_dashboard.php';</script>";
    exit();
}

$row = $result->fetch_assoc();

// ৪. আপডেট লজিক (ফর্ম সাবমিট হলে)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = $conn->real_escape_string($_POST['item_name']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);
    $location = $conn->real_escape_string($_POST['location']);
    $event_date = $_POST['event_date'];
    
    // ইমেজ আপলোড লজিক (যদি নতুন ছবি দেয়)
    $image_query = ""; // ডিফল্টভাবে ইমেজ কুয়েরি ফাঁকা
    if (!empty($_FILES["item_image"]["name"])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . time() . "_" . basename($_FILES["item_image"]["name"]);
        if (move_uploaded_file($_FILES["item_image"]["tmp_name"], $target_file)) {
            $image_query = ", image='$target_file'";
        }
    }

    // ডাটাবেস আপডেট এবং স্ট্যাটাস পেন্ডিং করা
    $update_sql = "UPDATE items SET 
                   item_name='$item_name', 
                   category='$category', 
                   description='$description', 
                   location='$location', 
                   event_date='$event_date', 
                   status='pending' 
                   $image_query 
                   WHERE id='$item_id' AND user_id='$user_id'";

    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Item updated successfully! It is now pending for admin approval.'); window.location.href='user_dashboard.php?page=myitem';</script>";
    } else {
        $message = "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item - UniFinder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <?php include 'header.php'; ?>

    <div class="form-container">
        <h2 class="form-title">Edit Your Item</h2>
        
        <?php if($message) echo "<p style='color:red;text-align:center;'>$message</p>"; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Item Name</label>
                <input type="text" name="item_name" value="<?php echo htmlspecialchars($row['item_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <option value="Electronics" <?php if($row['category']=='Electronics') echo 'selected'; ?>>Electronics</option>
                    <option value="Documents" <?php if($row['category']=='Documents') echo 'selected'; ?>>Documents (ID, Passport)</option>
                    <option value="Accessories" <?php if($row['category']=='Accessories') echo 'selected'; ?>>Accessories (Watch, Bag)</option>
                    <option value="Stationery" <?php if($row['category']=='Stationery') echo 'selected'; ?>>Stationery</option>
                    <option value="Others" <?php if($row['category']=='Others') echo 'selected'; ?>>Others</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date</label>
                <input type="date" name="event_date" value="<?php echo $row['event_date']; ?>" required>
            </div>

            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" value="<?php echo htmlspecialchars($row['location']); ?>" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" required><?php echo htmlspecialchars($row['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Update Image (Optional)</label>
                
                <?php if($row['image']): ?>
                    <div style="margin-bottom: 10px;">
                        <span style="font-size: 12px; color: #666;">Current Image:</span><br>
                        <img src="<?php echo $row['image']; ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;">
                    </div>
                <?php endif; ?>

                <div class="file-upload-wrapper">
                    <i class="fa-solid fa-cloud-arrow-up upload-icon"></i>
                    <p>Click to Upload New Image</p>
                    <input type="file" name="item_image" accept="image/*">
                </div>
            </div>

            <button type="submit" class="btn-submit">Update Item</button>
            <a href="user_dashboard.php?page=myitem" style="display:block; text-align:center; margin-top:15px; color:#555; text-decoration:none;">Cancel</a>
        </form>
    </div>

</body>
</html>