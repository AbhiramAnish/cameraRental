<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

include "../config.php";



    $item_id = $_GET['id']; 

    $sqlDelete = "DELETE FROM items WHERE item_id = ?";
    $stmtDelete = $conn->prepare($sqlDelete);
    $stmtDelete->bind_param("i", $item_id);

    if ($stmtDelete->execute()) {
        echo "<script>
                alert('Item removed successfully.');
                window.location.href='viewItems.php';
              </script>";
    } else {
        echo "<script>
                alert('Failed to remove item from database.');
                window.location.href='viewItems.php';
              </script>";
    }


?>
