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
    <title>View / Manage Items</title>


    <link rel="stylesheet" href="../css/viewItems.css">
</head>
<body>

<div class="header">
    <h2>View / Manage Items</h2>
    <div>
     <button class="home-btn" onclick="location.href='adminHome.php'">Home</button>
    <button class="logout-btn" onclick="location.href='logout.php'">Logout</button>
    </div>
</div>

<h2>All Items</h2>

<table class="items-table">
    <tr>
        <th>Sl No</th>
        <th>Image</th>
        <th>Name</th>
        <th>Type</th>
        <th>Price Per Day</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php
    $sql = "SELECT * FROM items";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0) {
        $i=1;
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>";
            echo "<td>".$i."</td>";
            echo "<td><img src='../".$row['img']."' alt='".$row['item_name']."'></td>";
            echo "<td>".$row['item_name']."</td>";
            echo "<td>".$row['type']."</td>";
            echo "<td>₹".$row['price']."</td>";
            echo "<td>".$row['status']."</td>";
            echo "<td>
                    <button class='action-btn edit-btn' onclick=\"location.href='editItem.php?id=".$row['item_id']."'\">Edit</button>
                    <button class='action-btn remove-btn' onclick=\"if(confirm('Are you sure?')){location.href='removeItem.php?id=".$row['item_id']."';}\">Remove</button>
                  </td>";
            echo "</tr>";
            $i++;
        }
    } else {
        echo "<tr><td colspan='7'>No items found.</td></tr>";
    }
    ?>

</table>

<div class="footer">
    © 2025 Camera Rental Kannur — Admin Panel
</div>

</body>
</html>
