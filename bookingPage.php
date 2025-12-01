<?php
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $_SESSION['customer_name'] = $_POST['name'];
    $_SESSION['customer_phone'] = $_POST['phone'];
    $_SESSION['customer_address'] = $_POST['address'];
    $_SESSION['customer_email'] = $_POST['email'];

    $_SESSION['item_id'] = $_POST['item_id'];

} else {
    echo "<script>
            alert('Please enter your details first');
            window.location.href='customerEntry.php?id=" . ($_SESSION['item_id'] ?? '') . "';
          </script>";
    exit();
}

$item_id = $_SESSION['item_id'];

include "config.php";


$sql = "SELECT * FROM items WHERE item_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $item_id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();

if (!$item) {
    echo "<script>alert('Item not found'); window.location.href='index.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking Page</title>
    <link rel="stylesheet" href="css/bookingPage.css">
</head>
<body>

<div class="header">
    <h2>Camera Rental Kannur</h2>
    <button class="back-btn" onclick="location.href='index.php'">Back to Home</button>
</div>

<div class="form-container">
    <h2>Book: <?php echo $item['item_name']; ?></h2>

    <p><strong>Price Per Day:</strong> ₹<?php echo $item['price']; ?></p>

    <form action="confirmBooking.php" method="POST" onsubmit="return validateDates();">

        <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">

        <label>Start Date</label>
        <input type="date" name="start_date" id="start_date" required>

        <label>End Date</label>
        <input type="date" name="end_date" id="end_date" required>

        <label>Total Days</label>
        <input type="text" id="num_days" name="num_days" readonly>

        <label>Total Price </label>
        <input type="text" id="total_price" name="price" readonly>

        <button type="submit" class="submit-btn">Confirm Booking</button>
    </form>
</div>

<div class="footer">© 2025 Camera Rental Kannur — All Rights Reserved</div>

<script>
document.getElementById("start_date").addEventListener("change", calculate);
document.getElementById("end_date").addEventListener("change", calculate);

function calculate() {
    let start = new Date(document.getElementById("start_date").value);
    let end = new Date(document.getElementById("end_date").value);

    if (end >= start) {
        let diffDays = (end - start) / (1000 * 60 * 60 * 24) + 1;
        document.getElementById("num_days").value = diffDays;

        let pricePerDay = <?php echo $item['price']; ?>;
        document.getElementById("total_price").value = diffDays * pricePerDay;
    } else {
        document.getElementById("num_days").value = "";
        document.getElementById("total_price").value = "";
    }
}

function validateDates() {
    let start = new Date(document.getElementById("start_date").value);
    let end = new Date(document.getElementById("end_date").value);

    if (end < start) {
        alert("Invalid date selection! Please choose correct dates.");
        return false;
    }
    return true;
}
</script>

</body>
</html>
