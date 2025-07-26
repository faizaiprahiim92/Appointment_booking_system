<?php
include '../includes/db.php';

// Get form data
$patient_name = $_POST['patient_name'];
$phone_number = $_POST['phone_number'];
$email = $_POST['email'] ?? null;
$department = $_POST['department'];
$doctor_name = $_POST['doctor_name'];
$appointment_date = $_POST['appointment_date'];
$appointment_time = $_POST['appointment_time'];

// Insert new appointment
$stmt = $conn->prepare("INSERT INTO hospital_appointments 
    (patient_name, phone_number, email, department, doctor_name, appointment_date, appointment_time) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $patient_name, $phone_number, $email, $department, $doctor_name, $appointment_date, $appointment_time);
$stmt->execute();

// Get the new appointment ID
$appointment_id = $stmt->insert_id;

// Count how many appointments are ahead of this one for the same date
$count_stmt = $conn->prepare("SELECT COUNT(*) as ahead 
    FROM hospital_appointments 
    WHERE appointment_date = ? AND created_at < NOW()");
$count_stmt->bind_param("s", $appointment_date);
$count_stmt->execute();
$result = $count_stmt->get_result();
$ahead = $result->fetch_assoc()['ahead'];

// Redirect to confirmation page
header("Location: ../confirmation.php?type=hospital&id=$appointment_id&name=".urlencode($patient_name)."&ahead=$ahead");
exit();
// Ku dar qaybtan query-ka
$sql = "SELECT doctor_name FROM doctors WHERE department = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $department);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $doctors[] = $row['doctor_name'];
}
?>
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
