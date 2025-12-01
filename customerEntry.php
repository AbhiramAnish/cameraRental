<?php
if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid item selection'); window.location.href='index.php';</script>";
    exit();
}

$item_id = $_GET['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Details</title>
    <link rel="stylesheet" href="css/customerEntry.css">
</head>
<body>


<div class="header">
    <h2>Camera Rental Kannur</h2>

    <button class="back-btn" onclick="location.href='index.php'">Back to Home</button>
</div>


<div class="form-container">
    <h2>Enter Your Details</h2>

    <form action="bookingPage.php" method="POST">
        <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Phone</label>
        <input type="text" name="phone" required>

        <label>Address</label>
        <input type="text" name="address" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <button type="submit" class="submit-btn">Proceed to Booking</button>
    </form>
</div>


<div class="footer">
    © 2025 Camera Rental Kannur — All Rights Reserved
</div>

</body>
</html>
