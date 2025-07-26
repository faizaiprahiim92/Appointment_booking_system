<?php
include '../includes/db.php';

// Handle delete action
if(isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM hospital_appointments WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) {
        $success = "Appointment deleted successfully!";
    } else {
        $error = "Failed to delete appointment.";
    }
}

$sql = "SELECT *, 
        (SELECT COUNT(*) FROM hospital_appointments WHERE created_at < h.created_at AND appointment_date = h.appointment_date) as queue_ahead
        FROM hospital_appointments h ORDER BY appointment_date, appointment_time";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Appointments</title>
    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- ✅ Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .animated {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }
    </style>
</head>
<body>

<div class="container py-5">
    <?php if(isset($success)): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle me-1"></i> <?= $success ?></div>
    <?php endif; ?>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-1"></i> <?= $error ?></div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success">
            <i class="fas fa-hospital me-2"></i> Hospital Appointments
        </h2>
        <a href="hospital_form.php" class="btn btn-outline-success">
            <i class="fas fa-user-plus me-1"></i> New Appointment
        </a>
    </div>

    <div class="card shadow-lg border-0 animated">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-success text-white">
                        <tr>
                            <th><i class="fas fa-id-badge"></i> ID</th>
                            <th><i class="fas fa-user"></i> Patient</th>
                            <th><i class="fas fa-clinic-medical"></i> Department</th>
                            <th><i class="fas fa-user-md"></i> Doctor</th>
                            <th><i class="fas fa-calendar-alt"></i> Date & Time</th>
                            <th><i class="fas fa-list-ol"></i> Queue</th>
                            <th><i class="fas fa-cogs"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td>
                                    <i class="fas fa-user-injured text-success me-1"></i>
                                    <?= htmlspecialchars($row['patient_name']) ?>
                                </td>
                                <td>
                                    <?php 
                                    $icons = [
                                        'Cardiology'   => 'fa-heartbeat text-danger',
                                        'Pediatrics'   => 'fa-baby text-info',
                                        'Orthopedics'  => 'fa-bone text-secondary',
                                        'Neurology'    => 'fa-brain text-warning',
                                        'General'      => 'fa-user-md text-primary'
                                    ];
                                    ?>
                                    <i class="fas <?= $icons[$row['department']] ?? 'fa-clinic-medical text-muted' ?> me-1"></i>
                                    <?= $row['department'] ?>
                                </td>
                                <td>
                                    <i class="fas fa-user-md text-primary me-1"></i>
                                    <?= htmlspecialchars($row['doctor_name']) ?>
                                </td>
                                <td>
                                    <i class="fas fa-calendar-day text-info me-1"></i>
                                    <?= date('M j, Y', strtotime($row['appointment_date'])) ?><br>
                                    <i class="fas fa-clock text-muted me-1"></i>
                                    <?= date('h:i A', strtotime($row['appointment_time'])) ?>
                                </td>
                                <td>
                                    <?php if ($row['queue_ahead'] > 0): ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-users me-1"></i><?= $row['queue_ahead'] ?> ahead
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Next
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="#" class="btn btn-sm btn-outline-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="hospital_form.php?edit_id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete_id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Ma hubtaa inaad rabto inaad tirtirto appointment-kan?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
