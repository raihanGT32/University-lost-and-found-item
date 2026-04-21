<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $item_name = $_POST['item_name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $event_date = $_POST['event_date'];
    $type = 'found'; 

    $image_path = "";
    if (!empty($_FILES["item_image"]["name"])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
        $target_file = $target_dir . time() . "_" . basename($_FILES["item_image"]["name"]);
        if (move_uploaded_file($_FILES["item_image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        }
    }

    $sql = "INSERT INTO items (user_id, type, item_name, category, description, location, event_date, image) 
            VALUES ('$user_id', '$type', '$item_name', '$category', '$description', '$location', '$event_date', '$image_path')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Found item reported! Thank you for your honesty.'); window.location.href='index.php';</script>";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Found Item - UniFinder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
<?php include 'header.php'; ?>

    <div class="form-container">
        <h2 class="form-title" style="color: #06b6d4;"><i class="fa-solid fa-circle-check"></i> Report Found Item</h2>
        
        <?php if($message) echo "<p style='color:red;text-align:center;'>$message</p>"; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Item Name</label>
                <input type="text" name="item_name" placeholder="Blue Umbrella" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <option value="">Select Category</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Documents">Documents</option>
                    <option value="Accessories">Accessories</option>
                    <option value="Stationery">Stationery</option>
                    <option value="Others">Others</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date Found</label>
                <input type="date" name="event_date" required>
            </div>

            <div class="form-group">
                <label>Location (Where did you find it?)</label>
                <input type="text" name="location" placeholder="E.g., Near Main Gate" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" placeholder="Describe the item details..." required></textarea>
            </div>

            <div class="form-group">
                <label>Upload Image (Optional)</label>
                <div class="file-upload-wrapper">
                    <i class="fa-solid fa-cloud-arrow-up upload-icon"></i>
                    <p>Click to Upload Image</p>
                    <input type="file" name="item_image" accept="image/*">
                </div>
            </div>

            <button type="submit" class="btn-submit" style="background-color: #06b6d4;">Submit Found Report</button>
        </form>
    </div>

</body>
</html>