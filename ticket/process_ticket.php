<?php
include '../includes/db.php';

// Get form data
$passenger_name = $_POST['passenger_name'];
$passport_number = $_POST['passport_number'];
$phone_number = $_POST['phone_number'];
$email = $_POST['email'] ?? null;
$departure_country = $_POST['departure_country'];
$destination_country = $_POST['destination_country'];
$departure_date = $_POST['departure_date'];
$departure_time = $_POST['departure_time'];

// Insert booking
$stmt = $conn->prepare("INSERT INTO ticket_bookings 
    (passenger_name, passport_number, phone_number, email, departure_country, destination_country, departure_date, departure_time) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $passenger_name, $passport_number, $phone_number, $email, $departure_country, $destination_country, $departure_date, $departure_time);
$stmt->execute();

// Get the new booking ID
$booking_id = $stmt->insert_id;

// Redirect to confirmation page
header("Location: ../confirmation.php?type=ticket&id=$booking_id&name=".urlencode($passenger_name));
exit();
?>
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
