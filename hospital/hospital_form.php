<?php 

include '../includes/header.php';
include '../includes/db.php'; 
$edit_mode = false;
$appointment = [];

if(isset($_GET['edit_id'])) {
    $edit_mode = true;
    $stmt = $conn->prepare("SELECT * FROM hospital_appointments WHERE id = ?");
    $stmt->bind_param("i", $_GET['edit_id']);
    $stmt->execute();
    $appointment = $stmt->get_result()->fetch_assoc();
}
?>

<!-- Enhanced Hospital Header Section -->
<section class="hospital-header bg-gradient-primary py-5 text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="mb-4">
                    <i class="fas fa-hospital fa-3x text-white mb-3 animate__animated animate__pulse"></i>
                    <h1 class="display-4 fw-bold mb-3">Medical Appointment Booking</h1>
                    <p class="lead mb-4">Fast and secure booking with Somalia's top healthcare specialists</p>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="badge bg-white text-primary fs-6 py-2 px-3 rounded-pill">
                            <i class="fas fa-clock me-1"></i> 24/7 Availability
                        </span>
                        <span class="badge bg-white text-primary fs-6 py-2 px-3 rounded-pill">
                            <i class="fas fa-user-md me-1"></i> Specialist Doctors
                        </span>
                        <span class="badge bg-white text-primary fs-6 py-2 px-3 rounded-pill">
                            <i class="fas fa-shield-alt me-1"></i> Secure System
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-center">
                <img src="../assets/images/naaghosbital.png" alt="Hospital Booking" class="img-fluid" style="max-height: 300px;">
            </div>
        </div>
    </div>
</section>

<!-- Guidelines -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="bg-white shadow-sm border-start border-5 border-primary rounded-4 p-4">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-info-circle fa-2x text-primary me-3"></i>
                <h4 class="fw-bold mb-0">Appointment Guidelines</h4>
            </div>
            <ul class="list-unstyled ps-4 mb-0" style="line-height: 1.8;">
                <li><i class="fas fa-clock text-success me-2"></i> Please arrive at least <strong>10 minutes</strong> before your appointment time.</li>
                <li><i class="fas fa-id-card text-info me-2"></i> Bring a valid <strong>ID card or medical documents</strong> if applicable.</li>
                <li><i class="fas fa-ban text-danger me-2"></i> If you cannot attend, please <strong>cancel at least 24 hours</strong> in advance.</li>
                <li><i class="fas fa-phone-alt text-warning me-2"></i> For <strong>emergencies</strong>, contact us directly through the hotline.</li>
                <li><i class="fas fa-notes-medical text-secondary me-2"></i> Ensure to follow <strong>COVID-19 safety protocols</strong> during your visit.</li>
            </ul>
        </div>
    </div>
</section>

<style>
.hospital-header {
    background: linear-gradient(135deg, #1a5fb4 0%, #2aa5a5 100%);
    position: relative;
    overflow: hidden;
}

.hospital-header::before {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
}

.hospital-header::after {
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

<!-- Meet Our Doctors -->
<section class="py-5 bg-light">
    <div class="container">
        <h4 class="text-primary fw-bold mb-4 text-center"><i class="fas fa-user-md me-2"></i> Meet Our Specialists</h4>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <img src="../assets/images/drahmed.jpg" class="rounded-circle mb-2" width="100" height="100">
                <h6 class="fw-bold mb-0">Dr. Ahmed Ali</h6>
                <small class="text-muted">Cardiologist</small>
            </div>
            <div class="col-md-4">
                <img src="../assets/images/drfatima.avif" class="rounded-circle mb-2" width="100" height="100">
                <h6 class="fw-bold mb-0">Dr. Fatima Hassan</h6>
                <small class="text-muted">Neurologist</small>
            </div>
            <div class="col-md-4">
                <img src="../assets/images/dromar.jpg" class="rounded-circle mb-2" width="100" height="100">
                <h6 class="fw-bold mb-0">Dr. Omar Yusuf</h6>
                <small class="text-muted">Pediatrician</small>
            </div>
        </div>
    </div>
</section>


<!-- Appointment Form -->
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 animated-card rounded-4">
                <div class="card-header bg-primary text-white py-3 text-center rounded-top-4">
                    <h3 class="card-title mb-0 fw-bold">
                        <i class="fas fa-hospital me-2"></i>Hospital Appointment
                    </h3>
                </div>
                <div class="card-body p-4">
                    <form action="process_hospital.php" method="POST" class="needs-validation" novalidate id="appointmentForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="patientName" class="form-label"><i class="fas fa-user me-1 text-primary"></i> Full Name</label>
                                <input type="text" class="form-control" id="patientName" name="patient_name" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="phoneNumber" class="form-label"><i class="fas fa-phone me-1 text-primary"></i> Phone Number</label>
                                <input type="tel" class="form-control" id="phoneNumber" name="phone_number" pattern="[0-9]{10}" required>
                                <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label"><i class="fas fa-envelope me-1 text-primary"></i> Email</label>
                                <input type="email" class="form-control" id="email" name="email">
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="department" class="form-label"><i class="fas fa-clinic-medical me-1 text-primary"></i> Department</label>
                                <select class="form-select" id="department" name="department" required>
                                    <option value="" selected disabled>Select Department</option>
                                    <option value="Cardiology">Cardiology</option>
                                    <option value="Pediatrics">Pediatrics</option>
                                    <option value="Orthopedics">Orthopedics</option>
                                    <option value="Neurology">Neurology</option>
                                    <option value="General">General</option>
                                </select>
                                <div class="invalid-feedback">Please select a department.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="doctor" class="form-label"><i class="fas fa-user-md me-1 text-primary"></i> Doctor</label>
                                <select class="form-select" id="doctor" name="doctor_name" disabled required>
                                    <option value="" selected disabled>Select Doctor</option>
                                </select>
                                <div class="invalid-feedback">Please select a doctor.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="appointmentDate" class="form-label"><i class="fas fa-calendar-alt me-1 text-primary"></i> Appointment Date</label>
                                <input type="date" class="form-control" id="appointmentDate" name="appointment_date" min="<?= date('Y-m-d') ?>" required>
                                <div class="invalid-feedback">Please select a valid date.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="appointmentTime" class="form-label"><i class="fas fa-clock me-1 text-primary"></i> Appointment Time</label>
                                <input type="time" class="form-control" id="appointmentTime" name="appointment_time" min="08:00" max="17:00" required>
                                <div class="invalid-feedback">Please select a valid time (8AM-5PM).</div>
                            </div>
                            <div class="col-12">
                                <label for="symptoms" class="form-label"><i class="fas fa-notes-medical me-1 text-primary"></i> Symptoms</label>
                                <textarea class="form-control" id="symptoms" name="symptoms" rows="3" required></textarea>
                                <div class="invalid-feedback">Please describe your symptoms.</div>
                            </div>
                            <div class="col-12 mt-4">
                                <button class="btn btn-primary w-100 py-2 shadow-sm" type="submit">
                                    <i class="fas fa-calendar-check me-2"></i> Book Appointment
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<<!-- Testimonials in Individual Blue Boxes -->
<section class="py-5">
    <div class="container">
        <h4 class="fw-bold text-primary text-center mb-4"><i class="fas fa-comments me-2"></i> What Patients Say</h4>
        <div class="row text-center">
            <!-- Testimonial 1 -->
            <div class="col-md-4 mb-4">
                <div class="border border-primary rounded-3 p-4 h-100 bg-primary bg-opacity-10">
                    <blockquote class="blockquote">
                        <p class="mb-3">"I got diagnosed quickly and treated well. Very organized system!"</p>
                        <footer class="blockquote-footer">Khadra M., Hargeisa</footer>
                    </blockquote>
                </div>
            </div>
            
            <!-- Testimonial 2 -->
            <div class="col-md-4 mb-4">
                <div class="border border-primary rounded-3 p-4 h-100 bg-primary bg-opacity-10">
                    <blockquote class="blockquote">
                        <p class="mb-3">"Easy to use appointment system and great doctors!"</p>
                        <footer class="blockquote-footer">Omar A., Mogadishu</footer>
                    </blockquote>
                </div>
            </div>
            
            <!-- Testimonial 3 -->
            <div class="col-md-4 mb-4">
                <div class="border border-primary rounded-3 p-4 h-100 bg-primary bg-opacity-10">
                    <blockquote class="blockquote">
                        <p class="mb-3">"Loved the experience. Will use again!"</p>
                        <footer class="blockquote-footer">Layla H., Garowe</footer>
                    </blockquote>
                </div>
            </div>
        </div>
    </div>
</section>



<?php include '../includes/footer.php'; ?>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<script>
// Doctor auto-fill
const departmentDoctors = {
    'Cardiology': ['Dr. Ahmed Ali', 'Dr. Fatima Hassan'],
    'Neurology': ['Dr. Mahmoud Jama', 'Dr. Hodan Ahmed'],
    'Pediatrics': ['Dr. Omar Yusuf', 'Dr. Aisha Mohamed'],
    'Orthopedics': ['Dr. Khalid Abdi', 'Dr. Nasra Ibrahim'],
    'General': ['Dr. Abdullahi Mohamed', 'Dr. Zahra Omar']
};

document.getElementById('department').addEventListener('change', function() {
    const department = this.value;
    const doctorSelect = document.getElementById('doctor');
    doctorSelect.innerHTML = '<option value="" selected disabled>Select Doctor</option>';
    if (department) {
        departmentDoctors[department].forEach(doctor => {
            const option = document.createElement('option');
            option.value = doctor;
            option.textContent = doctor;
            doctorSelect.appendChild(option);
        });
        doctorSelect.disabled = false;
    }
});

// Validation
const form = document.getElementById('appointmentForm');
form.addEventListener('submit', function(event) {
    let valid = true;
    const required = form.querySelectorAll('[required]');
    required.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            valid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    const phone = document.getElementById('phoneNumber');
    if (phone.value && !/^[0-9]{10}$/.test(phone.value)) {
        phone.classList.add('is-invalid');
        valid = false;
    }
    const email = document.getElementById('email');
    if (email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        email.classList.add('is-invalid');
        valid = false;
    }
    const date = new Date(document.getElementById('appointmentDate').value);
    const today = new Date();
    today.setHours(0,0,0,0);
    if (date < today) {
        document.getElementById('appointmentDate').classList.add('is-invalid');
        valid = false;
    }
    if (!valid) {
        event.preventDefault();
        event.stopPropagation();
    }
});

document.getElementById('phoneNumber').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
});
</script>

<style>
.animated-card { transition: transform 0.3s ease; }
.animated-card:hover { transform: scale(1.02); }
</style>
