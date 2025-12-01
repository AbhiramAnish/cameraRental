<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Camera Rental Kannur</title>
   <link rel="stylesheet" href="css/index.css">
</head>
<body>

<div class="header">
    <h2>Camera Rental Kannur</h2>

    <div class="header-buttons">
         <button class="contact-btn" onclick="location.href='contactAdmin.html'">Contact Admin</button>
        <button class="admin-btn" onclick="location.href='admin/login.html'">Login as Admin</button>
    </div>
</div>

<div class="banner">
    <div class="banner-text">
        Capture Your Moments. Rent Your Dream Camera/Lens Today!
    </div>
</div>

<div class="items-container">
    <?php
    $query = "SELECT * FROM items WHERE status='available'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)){
            if($row['status']=='available'){
            echo '<div class="item-card">';
            echo '<img src="'.$row['img'].'" alt="'.$row['item_name'].'">';
            echo '<div class="item-info">';
            echo '<h3>'.$row['item_name'].'</h3>';
            echo '<p>Per Day: ₹'.$row['price'].'</p>';
            echo '<button class="book-btn" onclick="location.href=`customerEntry.php?id='.$row['item_id'].'`" >Book Now</button>';
            echo '</div>';
            echo '</div>';
            }
        }
    } else {
        echo '<p>No cameras or lenses available at the moment.</p>';
    }
    ?>
</div>

<div class="footer">
    © 2025 Camera Rental Kannur — All Rights Reserved
</div>

</body>
</html>
