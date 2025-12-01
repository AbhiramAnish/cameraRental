<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

include "../config.php";



$booking_id = $_GET['booking_id'];


$sqlGet = "SELECT customer_id FROM bookings WHERE booking_id=?";
$stmtGet = $conn->prepare($sqlGet);
$stmtGet->bind_param("i", $booking_id);
$stmtGet->execute();
$result = $stmtGet->get_result();

if ($row = $result->fetch_assoc()) {
    $customer_id = $row['customer_id'];

    $sqlDeleteBooking = "DELETE FROM bookings WHERE booking_id=?";
    $stmtBooking = $conn->prepare($sqlDeleteBooking);
    $stmtBooking->bind_param("i", $booking_id);
    $stmtBooking->execute();


    $sqlDeleteCustomer = "DELETE FROM customers WHERE customer_id=?";
    $stmtCustomer = $conn->prepare($sqlDeleteCustomer);
    $stmtCustomer->bind_param("i", $customer_id);
    $stmtCustomer->execute();

    echo "<script>
            alert('Booking and customer deleted successfully');
            window.location.href='trackOrders.php';
          </script>";
} else {
    echo "<script>
            alert('Booking not found');
            window.location.href='trackOrders.php';
          </script>";
}
?>
