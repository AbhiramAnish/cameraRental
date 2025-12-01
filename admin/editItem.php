<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

include "../config.php";

// Check if id is passed
if (isset($_GET['id'])) {
    $item_id = $_GET['id'];

    // Fetch item details
    $sql = "SELECT * FROM items WHERE item_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $item = $result->fetch_assoc();
    } else {
        echo "<script>alert('Item not found'); window.location.href='viewItems.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('No item ID specified'); window.location.href='viewItems.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Item</title>
    <link rel="stylesheet" href="../css/editItem.css">
</head>
<body>

<div class="header">
    <h2>Edit Item</h2>
    <div>
      <button class="home-btn" onclick="location.href='adminHome.php'">Home</button>   
    <button class="logout-btn" onclick="location.href='logout.php'">Logout</button>
    </div>
</div>

<div class="form-container">
    <h2>Edit Item Details</h2>
    <form action="updateItem.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">

        <label for="item_name">Item Name:</label>
        <input type="text" name="item_name" id="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required>

        <label for="type">Type:</label>
        <select name="type" id="type" required>
            <option value="camera" <?php if($item['type']=='camera') echo 'selected'; ?>>Camera</option>
            <option value="lens" <?php if($item['type']=='lens') echo 'selected'; ?>>Lens</option>
        </select>

        <label for="price">Price Per Day (₹):</label>
        <input type="number" name="price" id="price" value="<?php echo $item['price']; ?>" required>

        <label for="status">Status:</label>
        <select name="status" id="status" required>
            <option value="available" <?php if($item['status']=='available') echo 'selected'; ?>>Available</option>
            <option value="booked" <?php if($item['status']=='booked') echo 'selected'; ?>>Booked</option>
        </select>

        <label for="image">Item Image: (leave blank to keep current)</label>
        <input type="file" name="image" id="image" accept="image/*">
        <br>
        <img src="../<?php echo $item['img']; ?>" alt="Current Image" style="width:150px; margin-top:10px; border-radius:6px;">

        <button type="submit" class="submit-btn">Update Item</button>
    </form>
</div>

<div class="footer">
    © 2025 Camera Rental Kannur — Admin Panel
</div>

</body>
</html>
