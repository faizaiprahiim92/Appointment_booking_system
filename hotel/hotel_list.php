<?php
include '../includes/db.php';
include '../includes/header.php';

// Handle delete action
if(isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM hotel_bookings WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) {
        $success = "Booking deleted successfully!";
    } else {
        $error = "Failed to delete booking.";
    }
}

$sql = "SELECT * FROM hotel_bookings ORDER BY check_in_date";
$result = $conn->query($sql);
?>

<div class="container py-5">
    <?php if(isset($success)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i><?= $success ?>
        </div>
    <?php endif; ?>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-warning">
            <i class="fas fa-hotel me-2"></i> Hotel Bookings
        </h2>
        <a href="hotel_form.php" class="btn btn-outline-warning">
            <i class="fas fa-calendar-plus me-1"></i> New Booking
        </a>
    </div>

    <div class="card shadow-lg border-0 animated fadeIn">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-warning text-white">
                        <tr>
                            <th><i class="fas fa-id-badge"></i> ID</th>
                            <th><i class="fas fa-user-tag"></i> Guest</th>
                            <th><i class="fas fa-door-open"></i> Room Type</th>
                            <th><i class="fas fa-sign-in-alt"></i> Check-In</th>
                            <th><i class="fas fa-sign-out-alt"></i> Check-Out</th>
                            <th><i class="fas fa-moon"></i> Nights</th>
                            <th><i class="fas fa-cogs"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): 
                            $check_in = new DateTime($row['check_in_date']);
                            $check_out = new DateTime($row['check_out_date']);
                            $nights = $check_out->diff($check_in)->days;

                            $icons = [
                                'Single' => 'fa-bed',
                                'Double' => 'fa-bed',
                                'Suite' => 'fa-couch',
                                'Deluxe' => 'fa-star'
                            ];
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td>
                                <i class="fas fa-user text-warning me-1"></i>
                                <?= htmlspecialchars($row['guest_name']) ?>
                            </td>
                            <td>
                                <i class="fas <?= $icons[$row['room_type']] ?? 'fa-door-closed' ?> text-muted me-1"></i>
                                <?= $row['room_type'] ?>
                            </td>
                            <td>
                                <i class="fas fa-calendar-day text-info me-1"></i>
                                <?= date('M j, Y', strtotime($row['check_in_date'])) ?>
                            </td>
                            <td>
                                <i class="fas fa-calendar-day text-danger me-1"></i>
                                <?= date('M j, Y', strtotime($row['check_out_date'])) ?>
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?= $nights ?> night<?= $nights != 1 ? 's' : '' ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="view_booking.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="hotel_form.php?edit_id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?delete_id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Ma hubtaa inaad rabto inaad tirtirto booking-kan?')">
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
<?php include '../includes/footer.php'; ?>
<!-- Font Awesome CDN (latest) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">