<?php 

require '../includes/db.php';
include '../includes/header.php';

$edit_mode = false;
$booking = [];

if(!isset($conn)) {
    die("Database connection error: Please check your db.php file");
}

if(isset($_GET['edit_id'])) {
    $edit_mode = true;
    try {
        $stmt = $conn->prepare("SELECT * FROM hotel_bookings WHERE id = ?");
        $stmt->bind_param("i", $_GET['edit_id']);
        $stmt->execute();
        $booking = $stmt->get_result()->fetch_assoc();
        
        if(!$booking) {
            header("Location: hotel_list.php");
            exit();
        }
    } catch(Exception $e) {
        die("Error fetching booking: " . $e->getMessage());
    }
}
?>

<!-- Enhanced Hotel Header Section -->
<section class="hotel-header bg-gradient-warning py-5 text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="mb-4">
                    <i class="fas fa-hotel fa-3x text-white mb-3 animate__animated animate__pulse"></i>
                    <h1 class="display-4 fw-bold mb-3">Hotel Reservation</h1>
                    <p class="lead mb-4">Book your perfect stay with Somalia's finest hotels</p>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="badge bg-white text-warning fs-6 py-2 px-3 rounded-pill">
                            <i class="fas fa-wifi me-1"></i> Free WiFi
                        </span>
                        <span class="badge bg-white text-warning fs-6 py-2 px-3 rounded-pill">
                            <i class="fas fa-swimming-pool me-1"></i> Swimming Pool
                        </span>
                        <span class="badge bg-white text-warning fs-6 py-2 px-3 rounded-pill">
                            <i class="fas fa-utensils me-1"></i> Breakfast Included
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-center">
                <img src="../assets/images/hotelka 234.png" alt="Hotel Booking" class="img-fluid" style="max-height: 1000px;">
            </div>
        </div>
    </div>
</section>

<style>
/* Unified Gold/Yellow Color Scheme */
img{
  width: 300px;
  height: 300px;
}
:root {
    --gold-primary: #FFD700;
    --gold-dark: #D4AF37;
    --gold-light: #FFEC8B;
}

.hotel-header {
    background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-dark) 100%);
}

.border-warning {
    border-color: var(--gold-primary) !important;
}

.text-warning {
    color: var(--gold-primary) !important;
}

.bg-warning {
    background-color: var(--gold-primary) !important;
}

.btn-warning {
    background-color: var(--gold-primary);
    border-color: var(--gold-primary);
    color: #000;
}

.btn-warning:hover {
    background-color: var(--gold-dark);
    border-color: var(--gold-dark);
    color: #000;
}

.badge.bg-warning {
    background-color: var(--gold-primary) !important;
}

/* Header decorations */
.hotel-header {
    position: relative;
    overflow: hidden;
}

.hotel-header::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
}

.hotel-header::after {
    content: "";
    position: absolute;
    bottom: -50px;
    left: -50px;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}

/* Card hover effects */
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

/* Form styling */
.form-control:focus {
    border-color: var(--gold-primary);
    box-shadow: 0 0 0 0.25rem rgba(255, 215, 0, 0.25);
}

/* Testimonial styling */
.testimonial-card {
    border-left: 3px solid var(--gold-primary);
}

/* Emergency contact section */
.bg-gradient-primary {
    background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-dark) 100%) !important;
}
</style>

<!-- Hotel Booking Guidelines Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="bg-white shadow-sm border-start border-5 border-warning rounded-4 p-4">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-info-circle fa-2x text-warning me-3"></i>
                <h4 class="fw-bold mb-0">Booking Guidelines</h4>
            </div>
            <ul class="list-unstyled ps-4 mb-0" style="line-height: 1.8;">
                <li><i class="fas fa-clock text-warning me-2"></i> Please check-in <strong>after 12:00 PM</strong> and check-out <strong>before 11:00 AM</strong>.</li>
                <li><i class="fas fa-id-card text-warning me-2"></i> Guests must present a valid <strong>ID or Passport</strong> at the time of check-in.</li>
                <li><i class="fas fa-ban text-warning me-2"></i> Cancellations must be made <strong>24 hours</strong> in advance to avoid charges.</li>
                <li><i class="fas fa-smoking-ban text-warning me-2"></i> <strong>Smoking is not allowed</strong> inside the rooms.</li>
                <li><i class="fas fa-paw text-warning me-2"></i> <strong>No pets</strong> are allowed unless stated otherwise.</li>
            </ul>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-5 bg-light text-center">
  <div class="container">
    <h2 class="fw-bold mb-4"><i class="fas fa-info-circle me-2 text-warning"></i> How It Works</h2>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card shadow-sm p-3 h-100">
          <i class="fas fa-hotel fa-2x text-warning mb-2"></i>
          <h5>Choose Room</h5>
          <p>Select your preferred room from various types.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm p-3 h-100">
          <i class="fas fa-calendar-alt fa-2x text-warning mb-2"></i>
          <h5>Pick Date</h5>
          <p>Set your check-in and check-out dates easily.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm p-3 h-100">
          <i class="fas fa-credit-card fa-2x text-warning mb-2"></i>
          <h5>Confirm Booking</h5>
          <p>Submit and receive instant confirmation.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm p-3 h-100">
          <i class="fas fa-smile fa-2x text-warning mb-2"></i>
          <h5>Enjoy Stay</h5>
          <p>Arrive & enjoy your comfortable stay</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Booking Form -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-warning text-white py-3 d-flex justify-content-center align-items-center gap-2">
                    <h3 class="card-title mb-0 text-center">
                        <i class="fas fa-hotel me-2"></i><?= $edit_mode ? 'Edit' : 'New' ?> Booking
                    </h3>
                </div>
                <div class="card-body p-4">
                    <form action="process_hotel.php" method="POST" class="needs-validation" novalidate id="hotelForm">
                        <input type="hidden" name="id" value="<?= $edit_mode ? $booking['id'] : '' ?>">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="guestName" class="form-label">
                                    <i class="fas fa-user me-1 text-warning"></i> Guest Name
                                </label>
                                <input type="text" class="form-control" id="guestName" name="guest_name" 
                                    value="<?= $edit_mode ? htmlspecialchars($booking['guest_name']) : '' ?>" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="phoneNumber" class="form-label">
                                    <i class="fas fa-phone-alt me-1 text-warning"></i> Phone Number
                                </label>
                                <input type="tel" class="form-control" id="phoneNumber" name="phone_number" 
                                    value="<?= $edit_mode ? htmlspecialchars($booking['phone_number']) : '' ?>" required>
                                <div class="invalid-feedback">Please enter a valid phone number.</div>
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-1 text-warning"></i> Email
                                </label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="<?= $edit_mode ? htmlspecialchars($booking['email']) : '' ?>">
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="roomType" class="form-label">
                                    <i class="fas fa-bed me-1 text-warning"></i> Room Type
                                </label>
                                <select class="form-select" id="roomType" name="room_type" required>
                                    <option value="" disabled <?= !$edit_mode ? 'selected' : '' ?>>Select Room Type</option>
                                    <option value="Single" <?= ($edit_mode && $booking['room_type'] == 'Single') ? 'selected' : '' ?>>Single Room</option>
                                    <option value="Double" <?= ($edit_mode && $booking['room_type'] == 'Double') ? 'selected' : '' ?>>Double Room</option>
                                    <option value="Suite" <?= ($edit_mode && $booking['room_type'] == 'Suite') ? 'selected' : '' ?>>Suite</option>
                                    <option value="Deluxe" <?= ($edit_mode && $booking['room_type'] == 'Deluxe') ? 'selected' : '' ?>>Deluxe Room</option>
                                </select>
                                <div class="invalid-feedback">Please select a room type.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="checkInDate" class="form-label">
                                    <i class="fas fa-calendar-alt me-1 text-warning"></i> Check-in Date
                                </label>
                                <input type="date" class="form-control" id="checkInDate" name="check_in_date" 
                                    value="<?= $edit_mode ? $booking['check_in_date'] : date('Y-m-d') ?>" 
                                    min="<?= date('Y-m-d') ?>" required>
                                <div class="invalid-feedback">Please select a valid date.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="checkOutDate" class="form-label">
                                    <i class="fas fa-door-open me-1 text-warning"></i> Check-out Date
                                </label>
                                <input type="date" class="form-control" id="checkOutDate" name="check_out_date" 
                                    value="<?= $edit_mode ? $booking['check_out_date'] : date('Y-m-d', strtotime('+1 day')) ?>" 
                                    min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                                <div class="invalid-feedback">Please select a valid date.</div>
                            </div>

                            <div class="col-12">
                                <label for="specialRequests" class="form-label">
                                    <i class="fas fa-comment-dots me-1 text-warning"></i> Special Requests
                                </label>
                                <textarea class="form-control" id="specialRequests" name="special_requests" rows="3"><?= $edit_mode ? htmlspecialchars($booking['special_requests']) : '' ?></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button class="btn btn-warning w-100 py-2" type="submit">
                                    <i class="fas fa-concierge-bell me-2"></i><?= $edit_mode ? 'Update Booking' : 'Book Now' ?>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials -->
<section class="py-5 bg-light text-center">
  <div class="container">
    <h2 class="fw-bold mb-4"><i class="fas fa-comment-dots me-2 text-warning"></i> Happy Guests</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card p-3 shadow-sm h-100 testimonial-card">
          <p class="mb-2">"Amazing service and very clean rooms!"</p>
          <small class="text-muted">- Amina, Mogadishu</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 shadow-sm h-100 testimonial-card">
          <p class="mb-2">"Loved the breakfast and peaceful environment."</p>
          <small class="text-muted">- Liibaan, Hargeisa</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 shadow-sm h-100 testimonial-card">
          <p class="mb-2">"Definitely booking again soon!"</p>
          <small class="text-muted">- Nasro, Garowe</small>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
// Client-side validation
document.getElementById('hotelForm').addEventListener('submit', function(event) {
    const form = event.target;
    const inputs = form.querySelectorAll('input[required], select[required]');
    let isValid = true;

    inputs.forEach(input => {
        input.classList.remove('is-invalid');
    });

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        }
    });

    const emailInput = document.getElementById('email');
    if (emailInput.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value)) {
        emailInput.classList.add('is-invalid');
        isValid = false;
    }

    const checkInDate = new Date(document.getElementById('checkInDate').value);
    const checkOutDate = new Date(document.getElementById('checkOutDate').value);
    
    if (checkInDate && checkOutDate && checkOutDate <= checkInDate) {
        document.getElementById('checkOutDate').classList.add('is-invalid');
        document.getElementById('checkOutDate').nextElementSibling.textContent = 'Check-out date must be after check-in date';
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault();
        event.stopPropagation();
        const firstInvalid = form.querySelector('.is-invalid');
        if (firstInvalid) {
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
    
    form.classList.add('was-validated');
});

document.getElementById('checkInDate').addEventListener('change', function() {
    const checkInDate = this.value;
    if (checkInDate) {
        const nextDay = new Date(checkInDate);
        nextDay.setDate(nextDay.getDate() + 1);
        document.getElementById('checkOutDate').min = nextDay.toISOString().split('T')[0];
        
        const checkOutDate = document.getElementById('checkOutDate').value;
        if (checkOutDate && new Date(checkOutDate) <= new Date(checkInDate)) {
            document.getElementById('checkOutDate').value = '';
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">