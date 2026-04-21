<?php
session_start();
include 'db.php';


$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';


$sql = "SELECT * FROM items WHERE status = 'approved'";


if ($search) {
    $sql .= " AND (item_name LIKE '%$search%' OR description LIKE '%$search%')";
}


if ($category) {
    $sql .= " AND category = '$category'";
}


if ($type) {
    $sql .= " AND type = '$type'";
}

$sql .= " ORDER BY created_at DESC"; 
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Items - UniFinder</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="browse-header">
        <form action="" method="GET" class="search-container">
            
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Search items by name, keyword..." value="<?php echo htmlspecialchars($search); ?>">
            </div>

            <div class="filter-box">
                <select name="category" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <option value="Electronics" <?php if($category=='Electronics') echo 'selected'; ?>>Electronics</option>
                    <option value="Documents" <?php if($category=='Documents') echo 'selected'; ?>>Documents</option>
                    <option value="Accessories" <?php if($category=='Accessories') echo 'selected'; ?>>Accessories</option>
                    <option value="Stationery" <?php if($category=='Stationery') echo 'selected'; ?>>Stationery</option>
                    <option value="Others" <?php if($category=='Others') echo 'selected'; ?>>Others</option>
                </select>
            </div>

            <div class="filter-box">
                <select name="type" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    <option value="lost" <?php if($type=='lost') echo 'selected'; ?>>Lost Items</option>
                    <option value="found" <?php if($type=='found') echo 'selected'; ?>>Found Items</option>
                </select>
            </div>

        </form>
    </div>

    <div style="max-width: 1100px; margin: 0 auto 20px; padding: 0 20px;">
        <h3 style="font-size: 20px; color: #333;">All Items</h3>
    </div>

    <div class="items-grid">
        <?php
        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        
                $img_src = $row['image'] ? $row['image'] : ''; 
         
                $icon_class = "fa-box-open";
                if ($row['category'] == 'Electronics') $icon_class = "fa-mobile-screen";
                if ($row['category'] == 'Documents') $icon_class = "fa-id-card";
                if ($row['category'] == 'Accessories') $icon_class = "fa-glasses";
        ?>
        
        <a href="item_details.php?id=<?php echo $row['id']; ?>" class="browse-card">
            
            <div class="card-icon">
                <?php if($img_src): ?>
                    <img src="<?php echo $img_src; ?>" alt="Item Image">
                <?php else: ?>
                    <i class="fa-solid <?php echo $icon_class; ?>"></i>
                <?php endif; ?>
            </div>

            <div class="card-info">
                <h4><?php echo htmlspecialchars($row['item_name']); ?></h4>
                <span class="category-text"><?php echo htmlspecialchars($row['category']); ?></span>
                
                <?php if($row['type'] == 'lost'): ?>
                    <span class="badge badge-lost">Lost</span>
                <?php else: ?>
                    <span class="badge badge-found">Found</span>
                <?php endif; ?>
                
                <span class="date-text"><?php echo date('M d, Y', strtotime($row['event_date'])); ?></span>
            </div>

        </a>
        
        <?php endwhile; else: ?>
            <p style="text-align:center; grid-column: 1/-1; color: #777;">No approved items found matching your search.</p>
        <?php endif; ?>
    </div>

</body>
</html>