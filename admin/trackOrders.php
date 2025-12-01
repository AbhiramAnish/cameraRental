<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

include "../config.php";


$sql = "SELECT b.booking_id, b.start_date, b.end_date, b.total_price, b.payment_status, b.return_status,
               c.name AS customer_name, c.phone, c.email, c.address,
               i.item_name, i.type, i.price AS per_day_price, i.img,i.item_id
        FROM bookings b
        JOIN customers c ON b.customer_id = c.customer_id
        JOIN items i ON b.item_id = i.item_id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Track Orders - Admin</title>
    <link rel="stylesheet" href="../css/trackOrders.css">
</head>
<body>

<div class="header">
    <h2>Camera Rental Kannur - Admin Panel</h2>
    <div>
      <button class="home-btn" onclick="location.href='adminHome.php'">Home</button>   
    <button class="logout-btn" onclick="location.href='logout.php'">Logout</button>
    </div>
</div>

<div class="cards-container">
    <?php
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
            echo '<div class="order-card">';
            echo '<img src="../'.$row['img'].'" alt="'.$row['item_name'].'">';
            echo '<div class="order-info">';
            echo '<h3>Booking ID: '.$row['booking_id'].'</h3>';
            echo '<p><strong>Customer:</strong> '.$row['customer_name'].'</p>';
            echo '<p><strong>Phone:</strong> '.$row['phone'].'</p>';
            echo '<p><strong>Email:</strong> '.$row['email'].'</p>';
            echo '<p><strong>Address:</strong> '.$row['address'].'</p>';
            echo '<p><strong>Item:</strong> '.$row['item_name'].' ('.$row['type'].')</p>';
            echo '<p><strong>Price/Day:</strong> ₹'.$row['per_day_price'].'</p>';
            echo '<p><strong>Start Date:</strong> '.$row['start_date'].'</p>';
            echo '<p><strong>End Date:</strong> '.$row['end_date'].'</p>';
            echo '<p><strong>Total Price:</strong> ₹'.$row['total_price'].'</p>';
            echo '<p><strong>Payment Status:</strong> '.$row['payment_status'].'</p>';
            echo '<p><strong>Return Status:</strong> '.$row['return_status'].'</p>';
           echo '<div class="order-buttons">';
           echo '<a href="itemStatus.php?item_id='.$row['item_id'].'" class="payment-btn">Give Item</a>';
echo '<a href="updateStatus.php?booking_id='.$row['booking_id'].'&action=payment" class="payment-btn">Change Payment</a>';
echo '<a href="updateStatus.php?booking_id='.$row['booking_id'].'&action=return" class="return-btn">Change Return</a>';
echo '<a href="deleteBooking.php?booking_id='.$row['booking_id'].'" class="delete-btn">Cancel</a>';
echo '</div>'; 
echo '</div>'; 
echo '</div>'; 
        }
    } else {
        echo '<p style="text-align:center; margin-top:20px;">No bookings found</p>';
    }
    ?>
</div>

<div class="footer">
    © 2025 Camera Rental Kannur — All Rights Reserved
</div>

</body>
</html>
