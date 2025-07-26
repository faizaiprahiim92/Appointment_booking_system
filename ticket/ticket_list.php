<?php
include '../includes/db.php';
include '../includes/header.php';

// Handle delete action
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM ticket_bookings WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    // Redirect to refresh the page and avoid resubmission
    header("Location: ticket_list.php");
    exit();
}

$sql = "SELECT * FROM ticket_bookings ORDER BY departure_date, departure_time";
$result = $conn->query($sql);
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success">
            <i class="fas fa-ticket-alt me-2"></i> Ticket Bookings
        </h2>
        <a href="ticket_form.php" class="btn btn-outline-success">
            <i class="fas fa-plus-circle me-1"></i> New Booking
        </a>
    </div>

    <?php if (isset($_GET['update']) && $_GET['update'] == 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> Ticket updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-lg border-0 animated fadeIn">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-success text-white">
                        <tr>
                            <th><i class="fas fa-id-badge"></i> ID</th>
                            <th><i class="fas fa-user"></i> Passenger</th>
                            <th><i class="fas fa-passport"></i> Passport No.</th>
                            <th><i class="fas fa-plane-departure"></i> From</th>
                            <th><i class="fas fa-plane-arrival"></i> To</th>
                            <th><i class="fas fa-clock"></i> Schedule</th>
                            <th><i class="fas fa-cogs"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td>
                                <i class="fas fa-user text-success me-1"></i>
                                <?= htmlspecialchars($row['passenger_name']) ?>
                            </td>
                            <td>
                                <span class="badge bg-dark">
                                    <i class="fas fa-passport me-1"></i><?= htmlspecialchars($row['passport_number']) ?>
                                </span>
                            </td>
                            <td>
                                <i class="fas fa-flag text-success me-1"></i>
                                <?= $row['departure_country'] ?>
                            </td>
                            <td>
                                <i class="fas fa-flag text-primary me-1"></i>
                                <?= $row['destination_country'] ?>
                            </td>
                            <td>
                                <i class="fas fa-calendar-day text-warning me-1"></i>
                                <?= date('M j, Y', strtotime($row['departure_date'])) ?>
                                <br>
                                <i class="fas fa-clock text-secondary me-1"></i>
                                <?= date('h:i A', strtotime($row['departure_time'])) ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="ticket_form.php?edit=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="ticket_list.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Are you sure you want to delete this ticket?')" title="Delete">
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