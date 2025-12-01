<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Camera Rental Kannur</title>
    <link rel="stylesheet" href="../css/adminHome.css">
</head>
<body>

<div class="header">
    <h2>Admin Dashboard</h2>
    
   
</div>

<div class="content">
    <h3>Welcome, <?php echo $_SESSION['admin']; ?> 👋</h3>

    <p>This is your admin panel. From here you can manage your camera items, update pricing, and control availability.</p>

    <div class="admin-actions">

    <a href="addItem.php" class="admin-card">Add New Item</a>

    <a href="viewItems.php" class="admin-card">View / Manage Items</a>

    <a href="trackOrders.php" class="admin-card">Track Customer Orders</a>

    <a href="logout.php" class="admin-card logout">Logout</a>

</div>

</div>

<div class="footer">
    © 2025 Camera Rental Kannur — Admin Panel
</div>

</body>
</html>
