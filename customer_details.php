<?php
include 'dbconnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $address = $_POST['address'];

    $total_amount = 50; // temporary amount (replace later with cart total)

    $stmt = $conn->prepare("
        INSERT INTO orders 
        (customer_name, email, phone, address, order_date, total_amount, status)
        VALUES (?, ?, ?, ?, NOW(), ?, 'pending')
    ");

    $stmt->bind_param("ssssi", $name, $email, $phone, $address, $total_amount);

    if ($stmt->execute()) {
        $order_id = $conn->insert_id;

        // IMPORTANT: redirect WITH order_id
        header("Location: payment.php?order_id=" . $order_id);
        exit;
    } else {
        die("Error creating order: " . $conn->error);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Details</title>
</head>
<body>

<h2>Customer Details</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="phone" placeholder="Phone" required><br><br>
    <textarea name="address" placeholder="Address" required></textarea><br><br>
    <button type="submit">Proceed to Payment</button>
</form>

</body>
</html>