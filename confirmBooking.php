<?php
session_start();
include "config.php";


$item_id     = $_POST['item_id'];
$start_date  = $_POST['start_date'];
$end_date    = $_POST['end_date'];
$num_days    = $_POST['num_days'];
$total_price = $_POST['price'];


$insertCustomer = "INSERT INTO customers (name, phone, email, address) 
                   VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($insertCustomer);
$stmt->bind_param(
    "ssss",
    $_SESSION['customer_name'],
    $_SESSION['customer_phone'],
    $_SESSION['customer_email'],
    $_SESSION['customer_address']
);

$stmt->execute();

$customer_id = $stmt->insert_id;

$insertBooking = "INSERT INTO bookings 
(customer_id, item_id, start_date, end_date, total_price, payment_status, return_status)
VALUES (?, ?, ?, ?, ?, 'pending', 'not given')";

$stmt = $conn->prepare($insertBooking);
$stmt->bind_param(
    "iissi",
    $customer_id,
    $item_id,
    $start_date,
    $end_date,
    $total_price
);

if ($stmt->execute()) {

    session_unset();
    session_destroy();

    echo "<script>
            alert('Booking Confirmed Successfully! for cancellation or any queries feel free to contact the admin! :) ');
            window.location.href='index.php';
          </script>";

} else {
    echo "<script>alert('Error saving booking'); 
    window.location.href='bookingPage.php';</script>";
}
?>
