<?php
session_start();
include "../config.php";  




$item_name = $_POST['item_name'];
$type      = $_POST['category'];
$price     = $_POST['price'];

$imageName = $_FILES['image']['name'];
$imageTemp = $_FILES['image']['tmp_name'];

$targetDir = "../uploads/";  
$targetFile = $targetDir . basename($imageName);

if (move_uploaded_file($imageTemp, $targetFile)) {

    $imagePath = "uploads/" . basename($imageName);

    $sql = "INSERT INTO items (item_name, type, price, img, status) 
            VALUES (?, ?, ?, ?, 'available')";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $item_name, $type, $price, $imagePath);

    if ($stmt->execute()) {
        echo "<script>
                alert('Item added successfully!');
                window.location.href='adminHome.php';
              </script>";
    } else {
        echo "<script>
                alert('Database Error: Could not add item.');
                window.location.href='addItem.php';
              </script>";
    }

} else {
    echo "<script>
            alert('Image upload failed.');
            window.location.href='addItem.php';
          </script>";
}

?>
