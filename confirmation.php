<?php
// Get parameters from URL first
$type = $_GET['type'] ?? '';
$name = $_GET['name'] ?? '';
$id = $_GET['id'] ?? '';
$ahead = $_GET['ahead'] ?? 0;

// Include files with correct paths
include '../Appointment_Booking_System/includes/header.php';
include './includes/db.php';

$type_map = [
    'hospital' => ['Hospital Appointment', 'hospital', 'primary', 'fa-hospital'],
    'ticket'   => ['Ticket Booking', 'ticket', 'success', 'fa-ticket-alt'],
    'hotel'    => ['Hotel Booking', 'hotel', 'warning', 'fa-hotel']
];

$type_name  = $type_map[$type][0] ?? 'Booking';
$type_icon  = $type_map[$type][3] ?? 'fa-calendar-check';
$type_color = $type_map[$type][2] ?? 'primary';

$quotes = [
    'hospital' => '🩺 “Your health is your wealth. Wishing you a speedy visit!”',
    'ticket'   => '✈️ “Get ready for takeoff! Safe travels and exciting adventures await.”',
    'hotel'    => '🛌 “Relax and recharge — your stay is just a dream away.”'
];
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-<?= $type_color ?> text-white py-3">
                    <h3 class="card-title mb-0 text-center">
                        <i class="fas <?= $type_icon ?> me-2"></i><?= $type_name ?> Confirmation
                    </h3>
                </div>

                <div class="card-body p-5 text-center">
                    <div class="mb-4">
                        <!-- Icon with circle and animation -->
                        <div class="icon-circle bg-<?= $type_color ?>-light mx-auto mb-3 shadow-sm" 
                             style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: all 0.3s ease;">
                            <i class="fas fa-check-circle fa-4x text-<?= $type_color ?>" 
                               style="transition: transform 0.4s ease;"></i>
                        </div>

                        <h4 class="mb-3">🎉 Thank you, <?= htmlspecialchars($name) ?>!</h4>
                        <p class="lead text-muted">✅ Your <?= $type_name ?> has been confirmed.</p>
                        <p class="text-muted fst-italic"><?= $quotes[$type] ?? '' ?></p>
                    </div>

                    <div class="alert alert-<?= $type_color ?> bg-<?= $type_color ?>-light border-<?= $type_color ?> shadow-sm">
                        <h5 class="alert-heading"><i class="fas fa-info-circle me-2"></i>📄 Booking Details</h5>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>🆔 Booking ID:</span>
                            <strong><?= $id ?></strong>
                        </div>
                        <?php if ($ahead > 0): ?>
                        <div class="d-flex justify-content-between">
                            <span>⏳ Queue Position:</span>
                            <strong><?= $ahead ?> <?= $ahead == 1 ? 'person' : 'people' ?> ahead of you</strong>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-5">
                        <a href="index.php" class="btn btn-outline-<?= $type_color ?> me-3 shadow-sm rounded-pill">
                            🏠 <i class="fas fa-home me-1"></i> Return Home
                        </a>
                        <a href="<?= $type ?>/<?= $type ?>_list.php" class="btn btn-<?= $type_color ?> shadow-sm rounded-pill">
                            📋 <i class="fas fa-list me-1"></i> View All Bookings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__.'/includes/footer.php'; ?>
<!-- Font Awesome CDN (latest) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
