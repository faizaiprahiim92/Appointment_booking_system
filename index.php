<?php
include './includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section bg-gradient-primary py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="mb-4">
                    <i class="fas fa-calendar-check fa-3x text-white mb-3 animate__animated animate__bounceIn"></i>
                    <h1 class="display-3 fw-bold text-white mb-3 animate__animated animate__fadeInDown">BookEasy</h1>
                    <p class="lead text-white mb-4 animate__animated animate__fadeIn animate__delay-1s">Quick and easy booking with just a few clicks</p>
                </div>

                <!-- Search Form -->
                <form class="d-flex mt-4 animate__animated animate__fadeIn animate__delay-2s" role="search">
                    <input class="form-control form-control-lg me-2 rounded-pill shadow-sm" 
                           type="search" 
                           placeholder="Search for a service..." 
                           aria-label="Search">
                    <button class="btn btn-outline-light btn-lg rounded-pill" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                
                <!-- Service Badges -->
                <div class="d-flex flex-wrap gap-3 mb-4 animate__animated animate__fadeIn animate__delay-1s">
                    <span class="badge bg-white text-primary fs-6 py-2 px-3 rounded-pill shadow-sm">
                        <i class="fas fa-hospital me-1"></i> Hospital
                    </span>
                    <span class="badge bg-white text-primary fs-6 py-2 px-3 rounded-pill shadow-sm">
                        <i class="fas fa-ticket-alt me-1"></i> Tickets
                    </span>
                    <span class="badge bg-white text-primary fs-6 py-2 px-3 rounded-pill shadow-sm">
                        <i class="fas fa-hotel me-1"></i> Hotels
                    </span>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-wrap gap-3 animate__animated animate__fadeInUp animate__delay-1s">
                    <a href="#services" class="btn btn-light btn-lg px-4 py-2 rounded-pill shadow">
                        <i class="fas fa-list-check me-2"></i> Our Services
                    </a>
                    <a href="#how-it-works" class="btn btn-outline-light btn-lg px-4 py-2 rounded-pill">
                        <i class="fas fa-play-circle me-2"></i> How It Works
                    </a>
                </div>
            </div>
            
            <!-- Hero Image -->
            <div class="col-lg-6 d-none d-lg-block text-center">
                <img src="./assets/images/5.png" 
                     alt="Booking Illustration" 
                     class="img-fluid animate-float" 
                     style="max-height: 500px; animation-duration: 6s;">
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-5 bg-white">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-primary mb-3 animate__animated animate__fadeIn">Our Services</h2>
            <p class="lead text-muted animate__animated animate__fadeIn animate__delay-1s">
                Book appointments quickly and easily with our streamlined system
            </p>
        </div>

        <div class="row g-4">
            <!-- Hospital Card -->
            <div class="col-md-3">
                <div class="card service-card h-100 border-0 shadow-sm animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                    <div class="card-img-top overflow-hidden">
                        <img src="./assets/images/nagtiihospitalka.jpg" 
                             class="img-fluid w-100 hover-zoom" 
                             alt="Hospital Appointment" 
                             style="height: 250px; object-fit: cover;">
                    </div>
                    <div class="card-body text-center p-4">
                        <div class="icon-circle bg-primary-light mb-4 mx-auto hover-bounce">
                            <i class="fas fa-hospital fa-3x text-primary"></i>
                        </div>
                        <h3 class="h4 mb-3">Hospital Appointment</h3>
                        <p class="text-muted mb-0">Book with specialist doctors in various departments</p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 text-center pb-4">
                        <a href="./hospital/hospital_form.php" class="btn btn-primary px-4 rounded-pill hover-scale">
                            <i class="fas fa-calendar-plus me-2"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Ticket Card -->
            <div class="col-md-3">
                <div class="card service-card h-100 border-0 shadow-sm animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                    <div class="card-img-top overflow-hidden">
                        <img src="./assets/images/nagtitikitka.jpg" 
                             class="img-fluid w-100 hover-zoom" 
                             alt="Ticket Booking" 
                             style="height: 250px; object-fit: cover;">
                    </div>
                    <div class="card-body text-center p-4">
                        <div class="icon-circle bg-success-light mb-4 mx-auto hover-bounce">
                            <i class="fas fa-ticket-alt fa-3x text-success"></i>
                        </div>
                        <h3 class="h4 mb-3">Ticket Booking</h3>
                        <p class="text-muted mb-0">Reserve your travel tickets to various destinations</p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 text-center pb-4">
                        <a href="./ticket/ticket_form.php" class="btn btn-success px-4 rounded-pill hover-scale">
                            <i class="fas fa-ticket-alt me-2"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Hotel Card -->
            <div class="col-md-3">
                <div class="card service-card h-100 border-0 shadow-sm animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                    <div class="card-img-top overflow-hidden">
                        <img src="./assets/images/hottelka.jpg" 
                             class="img-fluid w-100 hover-zoom" 
                             alt="Hotel Booking" 
                             style="height: 250px; object-fit: cover;">
                    </div>
                    <div class="card-body text-center p-4">
                        <div class="icon-circle bg-warning-light mb-4 mx-auto hover-bounce">
                            <i class="fas fa-hotel fa-3x text-warning"></i>
                        </div>
                        <h3 class="h4 mb-3">Hotel Booking</h3>
                        <p class="text-muted mb-0">Find and book comfortable rooms for your stay</p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 text-center pb-4">
                        <a href="./hotel/hotel_form.php" class="btn btn-warning px-4 rounded-pill text-white hover-scale">
                            <i class="fas fa-bed me-2"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Coming Soon Card -->
            <div class="col-md-3">
                <div class="card service-card h-100 border-0 shadow-sm text-center animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                    <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center">
                        <div class="icon-circle bg-danger-light mb-4 mx-auto hover-bounce">
                            <i class="fas fa-hourglass-half fa-9x text-danger animate__animated animate__pulse animate__infinite rotate-icon"></i>
                        </div>
                        <br><br><br><br>
                        <h3 class="h4 fw-bold text-danger mb-3">Coming Soon</h3>
                        <p class="text-muted">Stay tuned!<br>Exciting new features are on the way.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-primary mb-3 animate__animated animate__fadeIn">How It Works</h2>
            <p class="lead text-muted animate__animated animate__fadeIn animate__delay-1s">Simple steps to book your appointments</p>
        </div>
        
        <div class="row g-4">
            <!-- Step 1 -->
            <div class="col-md-4">
                <div class="text-center p-4 animate__animated animate__fadeIn" style="animation-delay: 0.1s;">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 hover-pulse" style="width: 80px; height: 80px;">
                        <i class="fas fa-mouse-pointer fa-2x"></i>
                    </div>
                    <h4 class="h5 mb-3">Select Service</h4>
                    <p class="text-muted mb-0">Choose between hospital, hotel, or ticket booking</p>
                </div>
            </div>
            
            <!-- Step 2 -->
            <div class="col-md-4">
                <div class="text-center p-4 animate__animated animate__fadeIn" style="animation-delay: 0.2s;">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 hover-pulse" style="width: 80px; height: 80px;">
                        <i class="fas fa-edit fa-2x"></i>
                    </div>
                    <h4 class="h5 mb-3">Fill Details</h4>
                    <p class="text-muted mb-0">Enter your information and preferences</p>
                </div>
            </div>
            
            <!-- Step 3 -->
            <div class="col-md-4">
                <div class="text-center p-4 animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 hover-pulse" style="width: 80px; height: 80px;">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h4 class="h5 mb-3">Confirm Booking</h4>
                    <p class="text-muted mb-0">Review and confirm your appointment</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-primary mb-3 animate__animated animate__fadeIn">What Our Customers Say</h2>
            <p class="lead text-muted animate__animated animate__fadeIn animate__delay-1s">Hear from people who have used our services</p>
        </div>
        
        <div class="row g-4">
            <!-- Testimonial 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                    <div class="card-body p-4">
                        <div class="mb-3 text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="mb-4 fst-italic">"Booking my doctor's appointment was so easy with BookEasy. Saved me hours of waiting!"</p>
                        <div class="d-flex align-items-center">
                            <img src="./assets/images/kii2.jpg" class="rounded-circle me-3 hover-rotate" width="50" height="50" alt="Customer">
                            <div>
                                <h6 class="mb-0">Ahmed Mohamed</h6>
                                <small class="text-muted">Mogadishu</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                    <div class="card-body p-4">
                        <div class="mb-3 text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="mb-4 fst-italic">"The hotel booking process was seamless. Found exactly what I needed in minutes!"</p>
                        <div class="d-flex align-items-center">
                            <img src="./assets/images/naagtii2.webp" class="rounded-circle me-3 hover-rotate" width="50" height="50" alt="Customer">
                            <div>
                                <h6 class="mb-0">Fatima Ali</h6>
                                <small class="text-muted">Hargeisa</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                    <div class="card-body p-4">
                        <div class="mb-3 text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="mb-4 fst-italic">"Never thought booking travel tickets could be this simple. Great service!"</p>
                        <div class="d-flex align-items-center">
                            <img src="./assets/images/ninkii1.jpeg" class="rounded-circle me-3 hover-rotate" width="50" height="50" alt="Customer">
                            <div>
                                <h6 class="mb-0">Omar Hassan</h6>
                                <small class="text-muted">Kismayo</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5 bg-gradient-primary text-white">
    <div class="container py-4 text-center">
        <h2 class="display-5 fw-bold mb-4 animate__animated animate__fadeIn">Ready to Book Your Appointment?</h2>
        <p class="lead mb-5 animate__animated animate__fadeIn animate__delay-1s">Join thousands of satisfied customers who have simplified their booking process</p>
        <a href="#services" class="btn btn-light btn-lg px-5 py-3 rounded-pill shadow hover-scale animate__animated animate__pulse animate__infinite">
            <i class="fas fa-calendar-check me-2"></i> Get Started Now
        </a>
    </div>
</section>
<!-- Video Demo Button -->
<div class="text-center mt-5">
    <a href="https://youtu.be/rQFLL2u_QvA?si=zh5upzjtytsQ1K3u" target="_blank" class="btn btn-outline-primary btn-lg rounded-pill">
        <i class="fas fa-play-circle me-2"></i> Watch Demo
    </a>
</div>

<style>
    /* Animation Keyframes */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
    
    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.7; }
        100% { transform: scale(1); opacity: 1; }
    }
    
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    /* General Styles */
    body {
        background-color: #f8f9fa;
    }
    
    /* Component Styles */
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .hover-scale {
        transition: transform 0.3s ease;
    }
    .hover-scale:hover {
        transform: scale(1.05);
    }
    
    .hover-zoom {
        transition: transform 0.5s ease;
    }
    .hover-zoom:hover {
        transform: scale(1.1);
    }
    
    .hover-bounce {
        transition: transform 0.3s ease;
    }
    .hover-bounce:hover {
        transform: translateY(-5px);
    }
    
    .hover-rotate {
        transition: transform 0.5s ease;
    }
    .hover-rotate:hover {
        transform: rotate(10deg);
    }
    
    .hover-pulse:hover {
        animation: pulse 1s infinite;
    }
    
    .icon-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .service-card {
        transition: all 0.3s ease;
    }
    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 100%);
    }
    
    .step-number {
        transition: all 0.3s ease;
    }
    
    .rotate-icon {
        animation: spin 2.5s linear infinite;
    }
</style>

<!-- External Resources -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>

<?php include 'includes/footer.php'; ?>