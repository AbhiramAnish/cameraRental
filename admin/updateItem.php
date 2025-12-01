<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

include "../config.php";

if (isset($_POST['item_id'])) {
    $item_id = $_POST['item_id'];
    $item_name = $_POST['item_name'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $status = $_POST['status'];



    
    if (!empty($_FILES['image']['name'])) {
        
        $imageName = $_FILES['image']['name'];
        $imageTemp = $_FILES['image']['tmp_name'];
        $targetDir = "uploads/";
        $targetFile = $targetDir . basename($imageName);

        move_uploaded_file($imageTemp, "../".$targetFile);

      
        $sqlUpdate = "UPDATE items SET item_name=?, type=?, price=?, status=?, img=? WHERE item_id=?";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        $stmtUpdate->bind_param("ssissi", $item_name, $type, $price, $status, $targetFile, $item_id);

    } else {
        
        $sqlUpdate = "UPDATE items SET item_name=?, type=?, price=?, status=? WHERE item_id=?";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        $stmtUpdate->bind_param("ssisi", $item_name, $type, $price, $status, $item_id);
    }

    
    if ($stmtUpdate->execute()) {
        echo "<script>
                alert('Item updated successfully.');
                window.location.href='viewItems.php';
              </script>";
    } else {
        echo "<script>
                alert('Failed to update item.');
                window.location.href='editItem.php?id=".$item_id."';
              </script>";
    }

} else {
    echo "<script>
            alert('Invalid request.');
            window.location.href='viewItems.php';
          </script>";
}
?>
