<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

include "../config.php";

if (!isset($_GET['booking_id']) || !isset($_GET['action'])) {
    echo "<script>alert('Invalid request'); window.location.href='trackOrders.php';</script>";
    exit();
}

$booking_id = $_GET['booking_id'];
$action = $_GET['action'];


$stmt = $conn->prepare("SELECT item_id, return_status FROM bookings WHERE booking_id=?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    echo "<script>alert('Booking not found'); window.location.href='trackOrders.php';</script>";
    exit();
}

$item_id = $booking['item_id'];

if ($action === "payment") {

    $sql = "UPDATE bookings SET payment_status = 
            CASE WHEN payment_status='pending' THEN 'paid' ELSE 'pending' END
            WHERE booking_id=?";

    $stmt2 = $conn->prepare($sql);
    $stmt2->bind_param("i", $booking_id);
    $stmt2->execute();    
    header("Location: trackOrders.php");
    exit();
}

if ($action === "return") {

    
    $sql = "UPDATE bookings 
            SET return_status=
                CASE
                    WHEN return_status='pending' THEN 'returned'
                    WHEN return_status='returned' THEN 'pending'
                    ELSE return_status
                END
            WHERE booking_id=?";

    $stmt2 = $conn->prepare($sql);
    $stmt2->bind_param("i", $booking_id);
    $stmt2->execute();


    $stmt3 = $conn->prepare("SELECT return_status FROM bookings WHERE booking_id=?");
    $stmt3->bind_param("i", $booking_id);
    $stmt3->execute();
    $newReturn = $stmt3->get_result()->fetch_assoc()['return_status'];


    $stmt4 = $conn->prepare("SELECT status FROM items WHERE item_id=?");
    $stmt4->bind_param("i", $item_id);
    $stmt4->execute();
    $itemStatus = $stmt4->get_result()->fetch_assoc()['status'];


    if ($itemStatus === "available") {


        $stmt5 = $conn->prepare("
            UPDATE bookings 
            SET return_status='not given'
            WHERE booking_id=?
        ");
        $stmt5->bind_param("i", $booking_id);
        $stmt5->execute();

    } else {

        if ($newReturn === "pending") {
            
            $stmt6 = $conn->prepare("UPDATE items SET status='unavailable' WHERE item_id=?");
            $stmt6->bind_param("i", $item_id);
            $stmt6->execute();
        } elseif ($newReturn === "returned") {
           
            $stmt7 = $conn->prepare("UPDATE items SET status='available' WHERE item_id=?");
            $stmt7->bind_param("i", $item_id);
            $stmt7->execute();
        }
    }

    header("Location: trackOrders.php");
    exit();
}
?>
