<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

include "../config.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Item</title>
    <link rel="stylesheet" href="../css/addItem.css">
</head>
<body>

<div class="header">
    <h2>Camera Rental Kannur - Admin</h2>
    <div>
    <button class="home-btn" onclick="location.href='adminHome.php'">Home</button>
    <button class="logout-btn" onclick="location.href='logout.php'">Logout</button>
    </div>   
</div>

<div class="form-container">
    <h2>Add New Item</h2>

    <form action="addItemProcess.php" method="POST" enctype="multipart/form-data">

        <label>Item Name:</label>
        <input type="text" name="item_name" required>

        <label>Category:</label>
        <select name="category" required>
            <option value="" selected disabled>Choose value</option>
            <option value="camera">Camera</option>
            <option value="lens">Lens</option>
        </select>

        <label>Price Per Day :</label>
        <input type="number" name="price" required>

        <label>Upload Image:</label>
        <input type="file" name="image" accept="image/*" required>

        <button type="submit" class="submit-btn">Add Item</button>
    </form>
</div>


<div class="footer">
    © 2025 Camera Rental Kannur — Admin Panel
</div>

</body>
</html>
