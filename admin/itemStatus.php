<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

include "../config.php";

if (!isset($_GET['item_id'])) {
    echo "<script>alert('Invalid item'); window.location.href='viewItems.php';</script>";
    exit();
}

$item_id = $_GET['item_id'];


$stmt = $conn->prepare("SELECT status FROM items WHERE item_id=?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if (!$item) {
    echo "<script>alert('Item not found'); window.location.href='viewItems.php';</script>";
    exit();
}

$currentStatus = $item['status'];

if ($currentStatus === "available") {

    $newStatus = "unavailable";

    
    $stmt2 = $conn->prepare("
        UPDATE bookings 
        SET return_status='pending'
        WHERE item_id=? AND return_status!='returned'
    ");
    $stmt2->bind_param("i", $item_id);
    $stmt2->execute();

} else {

    
    $newStatus = "available";

    
    $stmt3 = $conn->prepare("
        UPDATE bookings 
        SET return_status='not given'
        WHERE item_id=? 
    ");
    $stmt3->bind_param("i", $item_id);
    $stmt3->execute();
}


$stmt4 = $conn->prepare("UPDATE items SET status=? WHERE item_id=?");
$stmt4->bind_param("si", $newStatus, $item_id);
$stmt4->execute();

header("Location: trackOrders.php");
exit();
?>
