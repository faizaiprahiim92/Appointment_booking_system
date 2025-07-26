<?php 
include '../includes/db.php';
include '../includes/header.php';

// Initialize variables
$passengerName = $passportNumber = $phoneNumber = $email = $departureCountry = $destinationCountry = $departureDate = $departureTime = '';
$isEdit = false;

// Check if we're editing an existing ticket
if (isset($_GET['edit'])) {
    $isEdit = true;
    $id = $_GET['edit'];
    
    $stmt = $conn->prepare("SELECT * FROM ticket_bookings WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $ticket = $result->fetch_assoc();
    
    if ($ticket) {
        $passengerName = $ticket['passenger_name'];
        $passportNumber = $ticket['passport_number'];
        $phoneNumber = $ticket['phone_number'];
        $email = $ticket['email'];
        $departureCountry = $ticket['departure_country'];
        $destinationCountry = $ticket['destination_country'];
       $departureDate = $ticket['departure_date'];
        $departureTime = $ticket['departure_time'];
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $passengerName = $_POST['passenger_name'];
    $passportNumber = $_POST['passport_number'];
    $phoneNumber = $_POST['phone_number'];
    $email = $_POST['email'];
    $departureCountry = $_POST['departure_country'];
    $destinationCountry = $_POST['destination_country'];
    $departureDate = $_POST['departure_date'];
    $departureTime = $_POST['departure_time'];
    
    if ($isEdit) {
        $id = $_GET['edit'];
        $stmt = $conn->prepare("UPDATE ticket_bookings SET 
            passenger_name = ?, 
            passport_number = ?, 
            phone_number = ?, 
            email = ?, 
            departure_country = ?, 
            destination_country = ?, 
            departure_date = ?, 
            departure_time = ? 
            WHERE id = ?");
        $stmt->bind_param("ssssssssi", 
            $passengerName, $passportNumber, $phoneNumber, $email, 
            $departureCountry, $destinationCountry, $departureDate, $departureTime, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO ticket_bookings (
            passenger_name, passport_number, phone_number, email, 
            departure_country, destination_country, departure_date, departure_time
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", 
            $passengerName, $passportNumber, $phoneNumber, $email, 
            $departureCountry, $destinationCountry, $departureDate, $departureTime);
    }
    
    $stmt->execute();
    
    // Redirect to list page with success message
    $redirect = $isEdit ? "ticket_list.php?update=success" : "ticket_list.php";
    header("Location: $redirect");
    exit();
}
?>
<!-- Enhanced Ticket Header Section -->
<section class="ticket-header bg-gradient-success py-5 text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="mb-4">
                    <i class="fas fa-plane fa-3x text-white mb-3 animate__animated animate__pulse"></i>
                    <h1 class="display-4 fw-bold mb-3">Flight Ticket Booking</h1>
                    <p class="lead mb-4">Book your flights quickly and securely</p>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="badge bg-white text-success fs-6 py-2 px-3 rounded-pill">
                            <i class="fas fa-clock me-1"></i> Instant Confirmation
                        </span>
                        <span class="badge bg-white text-success fs-6 py-2 px-3 rounded-pill">
                            <i class="fas fa-shield-alt me-1"></i> Secure Payment
                        </span>
                        <span class="badge bg-white text-success fs-6 py-2 px-3 rounded-pill">
                            <i class="fas fa-headset me-1"></i> 24/7 Support
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-center">
                <img src="../assets/images/tikit5555.png" alt="Flight Booking" class="img-fluid" style="max-height: 500px;">
            </div>
        </div>
    </div>
</section>

<style>
/* Unified Green Color Scheme */
img{
  width: 300px;
  height: 300px;
}
:root {
    --green-primary: #28a745;
    --green-dark: #218838;
    --green-light: #5cb85c;
}

.ticket-header {
    background: linear-gradient(135deg, var(--green-primary) 0%, var(--green-dark) 100%);
}

.border-success {
    border-color: var(--green-primary) !important;
}

.text-success {
    color: var(--green-primary) !important;
}

.bg-success {
    background-color: var(--green-primary) !important;
}

.btn-success {
    background-color: var(--green-primary);
    border-color: var(--green-primary);
    color: white;
}

.btn-success:hover {
    background-color: var(--green-dark);
    border-color: var(--green-dark);
    color: white;
}

.badge.bg-success {
    background-color: var(--green-primary) !important;
}

/* Header decorations */
.ticket-header {
    position: relative;
    overflow: hidden;
}

.ticket-header::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
}

.ticket-header::after {
    content: "";
    position: absolute;
    bottom: -50px;
    left: -50px;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}
</style>
<!-- Ticket Booking Guidelines Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="bg-white shadow-sm border-start border-5 border-success rounded-4 p-4">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-info-circle fa-2x text-success me-3"></i>
                <h4 class="fw-bold mb-0">Travel Guidelines</h4>
            </div>
            <ul class="list-unstyled ps-4 mb-0" style="line-height: 1.8;">
                <li><i class="fas fa-clock text-primary me-2"></i> Arrive at the airport <strong>at least 2 hours</strong> before your departure time.</li>
                <li><i class="fas fa-passport text-warning me-2"></i> Carry a valid <strong>passport and visa</strong> if required for your destination.</li>
                <li><i class="fas fa-phone-volume text-info me-2"></i> Ensure your phone number and email are <strong>reachable</strong> for updates.</li>
                <li><i class="fas fa-times-circle text-danger me-2"></i> Cancellations must be done <strong>48 hours in advance</strong> for refund eligibility.</li>
                <li><i class="fas fa-briefcase text-secondary me-2"></i> Follow airline baggage rules to avoid <strong>extra charges</strong>.</li>
            </ul>
        </div>
    </div>
</section>
<!-- How It Works Section for Tickets -->
<section class="py-5 bg-light text-center">
  <div class="container">
    <h2 class="fw-bold mb-4">
      <i class="fas fa-route me-2 text-success"></i> How It Works ✈️
    </h2>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card shadow-sm p-3">
          <i class="fas fa-plane fa-2x text-success mb-2"></i>
          <h5>Choose Destination</h5>
          <p>Select where you want to go from our destination list.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm p-3">
          <i class="fas fa-calendar-check fa-2x text-success mb-2"></i>
          <h5>Select Date & Time</h5>
          <p>Pick your preferred departure date and time.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm p-3">
          <i class="fas fa-passport fa-2x text-success mb-2"></i>
          <h5>Enter Details</h5>
          <p>Fill in passenger & passport information.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card shadow-sm p-3">
          <i class="fas fa-plane-departure fa-2x text-success mb-2"></i>
          <h5>Confirm Booking</h5>
          <p>Submit and prepare to fly with peace of mind 🌍</p>
        </div>
      </div>
    </div>
  </div>
</section>


<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 animated fadeInUp">
                <div class="card-header bg-success text-white py-3">
                    <h3 class="card-title mb-0 text-center">
                        <i class="fas fa-ticket-alt me-2"></i>
                        <?= $isEdit ? 'Update Ticket' : 'Ticket Booking' ?>
                    </h3>
                </div>
                <div class="card-body p-4">
                    <form action="./process_ticket.php" method="POST" class="needs-validation" novalidate id="ticketForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="passengerName" class="form-label">
                                    <i class="fas fa-user text-success me-1"></i> Passenger Name
                                </label>
                                <input type="text" class="form-control" id="passengerName" name="passenger_name" 
                                       value="<?= htmlspecialchars($passengerName) ?>" required>
                                <div class="invalid-feedback">Please enter passenger name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="passportNumber" class="form-label">
                                    <i class="fas fa-id-card text-success me-1"></i> Passport Number
                                </label>
                                <input type="text" class="form-control" id="passportNumber" name="passport_number" 
                                       pattern="[A-Za-z0-9]{8,12}" value="<?= htmlspecialchars($passportNumber) ?>" required>
                                <div class="invalid-feedback">8-12 characters, letters or numbers.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="phoneNumber" class="form-label">
                                    <i class="fas fa-phone text-success me-1"></i> Phone Number
                                </label>
                                <input type="tel" class="form-control" id="phoneNumber" name="phone_number" 
                                       pattern="[0-9]{10,15}" value="<?= htmlspecialchars($phoneNumber) ?>" required>
                                <div class="invalid-feedback">Enter valid phone (10-15 digits).</div>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope text-success me-1"></i> Email
                                </label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($email) ?>">
                                <div class="invalid-feedback">Enter a valid email.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="departureCountry" class="form-label">
                                    <i class="fas fa-plane text-success me-1"></i> Departure Country
                                </label>
                                <select class="form-select" id="departureCountry" name="departure_country" required>
                                    <option value="" disabled>Select Country</option>
                                    <option value="Somalia" <?= $departureCountry == 'Somalia' ? 'selected' : '' ?>>Somalia</option>
                                    <option value="Kenya" <?= $departureCountry == 'Kenya' ? 'selected' : '' ?>>Kenya</option>
                                    <option value="Ethiopia" <?= $departureCountry == 'Ethiopia' ? 'selected' : '' ?>>Ethiopia</option>
                                    <option value="Djibouti" <?= $departureCountry == 'Djibouti' ? 'selected' : '' ?>>Djibouti</option>
                                </select>
                                <div class="invalid-feedback">Select departure country.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="destinationCountry" class="form-label">
                                    <i class="fas fa-globe-africa text-success me-1"></i> Destination Country
                                </label>
                                <select class="form-select" id="destinationCountry" name="destination_country" required>
                                    <option value="" disabled>Select Country</option>
                                    <option value="Turkey" <?= $destinationCountry == 'Turkey' ? 'selected' : '' ?>>Turkey</option>
                                    <option value="UAE" <?= $destinationCountry == 'UAE' ? 'selected' : '' ?>>UAE</option>
                                    <option value="Saudi Arabia" <?= $destinationCountry == 'Saudi Arabia' ? 'selected' : '' ?>>Saudi Arabia</option>
                                    <option value="Qatar" <?= $destinationCountry == 'Qatar' ? 'selected' : '' ?>>Qatar</option>
                                    <option value="South Africa" <?= $destinationCountry == 'South Africa' ? 'selected' : '' ?>>South Africa</option>
                                    <option value="China" <?= $destinationCountry == 'China' ? 'selected' : '' ?>>China</option>
                                    <option value="Cameroon" <?= $destinationCountry == 'Cameroon' ? 'selected' : '' ?>>Cameroon</option>
                                    <option value="Hargaysa" <?= $destinationCountry == 'Hargaysa' ? 'selected' : '' ?>>Hargaysa</option>
                                    <option value="Jabouti" <?= $destinationCountry == 'Jabouti' ? 'selected' : '' ?>>Jabouti</option>
                                    <option value="Somalia" <?= $destinationCountry == 'Somalia' ? 'selected' : '' ?>>Somalia</option>
                                    <option value="Kenya" <?= $destinationCountry == 'Kenya' ? 'selected' : '' ?>>Kenya</option>
                                    <option value="Ethiopia" <?= $destinationCountry == 'Ethiopia' ? 'selected' : '' ?>>Ethiopia</option>
                                </select>
                                <div class="invalid-feedback">Select destination country.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="departureDate" class="form-label">
                                    <i class="fas fa-calendar-alt text-success me-1"></i> Departure Date
                                </label>
                                <input type="date" class="form-control" id="departureDate" name="departure_date" 
                                       min="<?= date('Y-m-d') ?>" value="<?= $departureDate ?>" required>
                                <div class="invalid-feedback">Select a valid date.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="departureTime" class="form-label">
                                    <i class="fas fa-clock text-success me-1"></i> Departure Time
                                </label>
                                <input type="time" class="form-control" id="departureTime" name="departure_time" 
                                       min="06:00" max="23:59" value="<?= $departureTime ?>" required>
                                <div class="invalid-feedback">Time must be 6:00–23:59.</div>
                            </div>

                            <div class="col-12 mt-4">
                                <button class="btn btn-success w-100 py-2" type="submit">
                                    <i class="fas fa-plane-departure me-2"></i>
                                    <?= $isEdit ? 'Update Ticket' : 'Book Ticket' ?>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ticket Testimonials -->
<section class="py-5 bg-light text-center">
  <div class="container">
    <h2 class="fw-bold mb-4"><i class="fas fa-comment-alt me-2 text-success"></i> Happy Travelers 🧳</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card p-3 shadow-sm h-100">
          <p class="mb-2">"Smooth booking process and great service!"</p>
          <small class="text-muted">- Mahad, Nairobi</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 shadow-sm h-100">
          <p class="mb-2">"I got my ticket instantly. Super easy!"</p>
          <small class="text-muted">- Amal, Hargeisa</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 shadow-sm h-100">
          <p class="mb-2">"The support team was very helpful!"</p>
          <small class="text-muted">- Yusuf, Addis Ababa</small>
        </div>
      </div>
    </div>
  </div>
</section>




<!-- Keep the existing JavaScript validation code -->
<script>
document.getElementById('ticketForm').addEventListener('submit', function(event) {
    const form = event.target;
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;

    // Clear previous invalid states
    requiredFields.forEach(field => {
        field.classList.remove('is-invalid');
    });

    // Validate each required field
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        }
    });

    // Validate email format if provided
    const email = document.getElementById('email');
    if (email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        email.classList.add('is-invalid');
        isValid = false;
    }

    // Validate passport number format
    const passport = document.getElementById('passportNumber');
    if (passport.value && !/^[A-Za-z0-9]{8,12}$/.test(passport.value)) {
        passport.classList.add('is-invalid');
        isValid = false;
    }

    // Validate phone number format
    const phone = document.getElementById('phoneNumber');
    if (phone.value && !/^[0-9]{10,15}$/.test(phone.value)) {
        phone.classList.add('is-invalid');
        isValid = false;
    }

    // Validate departure time is within allowed hours
    const timeInput = document.getElementById('departureTime');
    const time = timeInput.value;
    if (time && (time < '06:00' || time > '23:59')) {
        timeInput.classList.add('is-invalid');
        isValid = false;
    }

    // Validate date is not in the past
    const dateInput = document.getElementById('departureDate');
    const selectedDate = new Date(dateInput.value);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (selectedDate < today) {
        dateInput.classList.add('is-invalid');
        dateInput.nextElementSibling.textContent = 'Date cannot be in the past';
        isValid = false;
    }

    // Validate departure and destination countries are different
    const departureCountry = document.getElementById('departureCountry').value;
    const destinationCountry = document.getElementById('destinationCountry').value;
    if (departureCountry && destinationCountry && departureCountry === destinationCountry) {
        document.getElementById('destinationCountry').classList.add('is-invalid');
        document.getElementById('destinationCountry').nextElementSibling.textContent = 'Destination must be different from departure';
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault();
        event.stopPropagation();
        
        // Scroll to the first invalid field
        const firstInvalid = form.querySelector('.is-invalid');
        if (firstInvalid) {
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
    
    form.classList.add('was-validated');
});

// Real-time validation for phone number
document.getElementById('phoneNumber').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);
});

// Real-time validation for passport number
document.getElementById('passportNumber').addEventListener('input', function() {
    this.value = this.value.replace(/[^A-Za-z0-9]/g, '').slice(0, 12);
});

// Reset destination country error when changed
document.getElementById('destinationCountry').addEventListener('change', function() {
    this.classList.remove('is-invalid');
});

</script>

<?php include '../includes/footer.php'; ?>
<!-- Font Awesome CDN (latest) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">