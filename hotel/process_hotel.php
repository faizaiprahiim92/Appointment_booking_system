<?php
include '../includes/db.php';  // Hubi in file-kaasi jiro oo uu abuuro $conn

// ✅ Hubi in formka si sax ah u dirayo POST data
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Xogta laga helay formka
    $guest_name = $_POST['guest_name'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    $email = $_POST['email'] ?? null;
    $room_type = $_POST['room_type'] ?? '';
    $check_in_date = $_POST['check_in_date'] ?? '';
    $check_out_date = $_POST['check_out_date'] ?? '';
    $special_requests = $_POST['special_requests'] ?? null;

    // ✅ Hubinta in taariikhaha sax yihiin
    try {
        $check_in = new DateTime($check_in_date);
        $check_out = new DateTime($check_out_date);
        $nights = $check_out->diff($check_in)->days;
    } catch (Exception $e) {
        die("Invalid date format: " . $e->getMessage());
    }

    // ✅ Isku dubarid xogta & keydinta
    $stmt = $conn->prepare("INSERT INTO hotel_bookings 
        (guest_name, phone_number, email, room_type, check_in_date, check_out_date, special_requests) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param("sssssss", $guest_name, $phone_number, $email, $room_type, $check_in_date, $check_out_date, $special_requests);
        $stmt->execute();

        // ✅ Hel ID-ga booking-ka
        $booking_id = $stmt->insert_id;

        $stmt->close();
        $conn->close();

        // ✅ U dir user-ka page-ka guusha
        header("Location: ../confirmation.php?type=hotel&id=$booking_id&name=" . urlencode($guest_name));
        exit();
    } else {
        die("Error preparing statement: " . $conn->error);
    }

} else {
    // Haddii aan POST aheyn
    header("Location: ../hotel/hotel_form.php");
    exit();
}
?>
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

