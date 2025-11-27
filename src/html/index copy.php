<?php
session_start();
include '../koneksi.php';
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mecca</title>
  <meta name="description" content="Professional auto repair services with certified mechanics. We service all makes and models with top-quality parts.">
  <link rel="shortcut icon" type="image/png" href="../assets/images/logos/Mecca2.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .navbar {
      padding: 15px 0;
      background-color: white !important;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    /* Menu Navigasi */
    .navbar-nav .nav-item {
      display: flex;
      align-items: center;
    }

    .navbar-nav .nav-link {
      color: #333 !important;
      font-weight: 500;
      font-size: 0.95rem;
      padding: 8px 15px;
      margin: 0 2px;
      letter-spacing: 0.5px;
    }

    .navbar-nav .nav-link:hover {
      color: #5D87FF !important;
    }

    .navbar-nav .nav-link.active {
      color: #5D87FF !important;
      font-weight: 600;
    }

    /* Tombol Login & Sign Up */
    .navbar-nav .btn-nav {
      padding: 8px 20px;
      font-size: 0.95rem;
      font-weight: 600;
      border-radius: 50px;
      margin: 0 5px;
      transition: all 0.3s ease;
    }

    .btn-login {
      background-color: #5D87FF;
      color: white !important;
      border: 1px solid #5D87FF;
    }

    .btn-signup {
      background-color: transparent;
      color: #5D87FF !important;
      border: 1px solid #5D87FF;
    }

    .btn-login:hover {
      background-color: #4a75e6;
      border-color: #4a75e6;
    }

    .btn-signup:hover {
      background-color: #f8f9fa;
    }

    /* Hero Section */
    .hero-section {
      background: url('../assets/images/backgrounds/desktop01.png') no-repeat center center;
      background-size: cover;
      padding: 200px 0 100px;
      text-align: left;
      position: relative;
    }

    .hero-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0,0,0,0.5);
      z-index: 0;
    }

    .hero-content {
      position: relative;
      z-index: 1;
      max-width: 600px;
    }

    .hero-section h1.display-4 {
      color: #ffffff !important;
      font-weight: 700;
      font-size: 2.8rem;
      margin-bottom: 20px;
      line-height: 1.2;
    }

    .hero-section p.lead {
      color: #ffffff;
      font-size: 1.2rem;
      margin-bottom: 30px;
      line-height: 1.6;
    }

    .btn-hero {
      padding: 12px 30px;
      font-size: 1rem;
      font-weight: 600;
      border-radius: 50px;
      margin-right: 15px;
      margin-bottom: 15px;
    }

    /* Back to Top Button Styles */
    .back-to-top {
      position: fixed;
      right: 30px;
      bottom: 30px;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background-color: #5D87FF;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      z-index: 9999;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      border: 2px solid rgba(255,255,255,0.8);
    }
    
    .back-to-top.active {
      opacity: 1;
      visibility: visible;
    }
    
    .back-to-top:hover {
      background-color: #4a75e6;
      transform: translateY(-3px);
    }
    
    .back-to-top i {
      font-size: 20px;
    }
  </style>
</head>
<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">
        <img src="../assets/images/logos/MECCA.png" alt="Mecca Auto Repair" height="40">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item">
            <a class="nav-link active" href="#home">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#about">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#services">Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#contact">Contact</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-login btn-nav" href="./authentication-login.php">Login</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-signup btn-nav" href="./authentication-register.php">Sign Up</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section" id="home">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="hero-content">
            <h1 class="display-4 fw-bold mb-4">Salas Motor 6704</h1>
            <p class="lead mb-4">Professional auto repair services with certified mechanics. We service all makes and models with top-quality parts.</p>
            <div class="d-flex flex-wrap">
              <a href="#contact" class="btn btn-primary btn-hero">Book Appointment</a>
              <a href="#services" class="btn btn-outline-primary btn-hero">Our Services</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="py-5 bg-light" id="services">
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-lg-6 text-center">
          <h2 class="section-title">Our Services</h2>
          <p class="text-muted">We provide various motorcycle repair services for all brands and models</p>
        </div>
      </div>     
      <div class="row g-4 mt-4">
        <div class="col-lg-4 col-md-6">
          <div class="service-card card h-100">
            <div class="card-body text-center p-4">
              <div class="service-icon">
                <i class="fas fa-battery-full"></i>
              </div>
              <h4 class="mb-3">Battery Service</h4>
              <p class="text-muted">Inspection, replacement, and maintenance of motorcycle battery charging systems.</p>
            </div>
          </div>
        </div>        
        <div class="col-lg-4 col-md-6">
          <div class="service-card card h-100">
            <div class="card-body text-center p-4">
              <div class="service-icon">
                <i class="fas fa-oil-can"></i>
              </div>
              <h4 class="mb-3">Oil Change</h4>
              <p class="text-muted">Periodic engine oil replacement with premium oil for optimal engine performance.</p>
            </div>
          </div>
        </div>        
        <div class="col-lg-4 col-md-6">
          <div class="service-card card h-100">
            <div class="card-body text-center p-4">
              <div class="service-icon">
                <i class="fas fa-cog"></i>
              </div>
              <h4 class="mb-3">Tire Service</h4>
              <p class="text-muted">Tire rotation, balancing, alignment, and replacement for comfortable riding.</p>
            </div>
          </div>
        </div>        
        <div class="col-lg-4 col-md-6">
          <div class="service-card card h-100">
            <div class="card-body text-center p-4">
              <div class="service-icon">
                <i class="fas fa-exclamation-triangle"></i>
              </div>
              <h4 class="mb-3">Brake Repair</h4>
              <p class="text-muted">Brake system service including pad replacement, disc repair, and brake fluid change.</p>
            </div>
          </div>
        </div>        
        <div class="col-lg-4 col-md-6">
          <div class="service-card card h-100">
            <div class="card-body text-center p-4">
              <div class="service-icon">
                <i class="fas fa-fan"></i>
              </div>
              <h4 class="mb-3">Cooling System Service</h4>
              <p class="text-muted">Engine cooling system maintenance and radiator fluid replacement.</p>
            </div>
          </div>
        </div>        
        <div class="col-lg-4 col-md-6">
          <div class="service-card card h-100">
            <div class="card-body text-center p-4">
              <div class="service-icon">
                <i class="fas fa-motorcycle"></i>
              </div>
              <h4 class="mb-3">Engine Overhaul</h4>
              <p class="text-muted">Complete engine repair from tune-up to complete engine disassembly.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- About Section -->
  <section class="py-5" id="about">
    <div class="container py-5">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <img src="../assets/images/backgrounds/desktop021.png" alt="Our Team" class="img-fluid rounded shadow">
        </div>
        <div class="col-lg-6">
          <h2 class="section-title text-start">About Mecca Auto Repair</h2>
          <p class="text-muted mb-4">Founded in 2020, Mecca Auto Repair has been serving the community with honest, reliable auto repair services for over a decade.</p>
          
          <div class="row g-4">
            <div class="col-md-6">
              <div class="feature-box">
                <h5><i class="fas fa-award text-primary me-2"></i> Certified Technicians</h5>
                <p class="text-muted mb-0">Our ASE-certified mechanics have years of experience working on all vehicle makes and models.</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="feature-box">
                <h5><i class="fas fa-shield-alt text-primary me-2"></i> Warranty</h5>
                <p class="text-muted mb-0">12-month/12,000-mile warranty on all parts and labor for your peace of mind.</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="feature-box">
                <h5><i class="fas fa-tools text-primary me-2"></i> Quality Parts</h5>
                <p class="text-muted mb-0">We use only OEM or premium aftermarket parts for all repairs and replacements.</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="feature-box">
                <h5><i class="fas fa-clock text-primary me-2"></i> Quick Service</h5>
                <p class="text-muted mb-0">Most services completed same-day with our efficient workflow and dedicated team.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="py-5 bg-primary text-white">
    <div class="container py-4">
      <div class="row text-center g-4">
        <div class="col-md-3 col-6">
          <h2 class="display-4 fw-bold">5+</h2>
          <p class="mb-0">Years Experience</p>
        </div>
        <div class="col-md-3 col-6">
          <h2 class="display-4 fw-bold">100+</h2>
          <p class="mb-0">Vehicles Serviced</p>
        </div>
        <div class="col-md-3 col-6">
          <h2 class="display-4 fw-bold">98%</h2>
          <p class="mb-0">Customer Satisfaction</p>
        </div>
        <div class="col-md-3 col-6">
          <h2 class="display-4 fw-bold">10+</h2>
          <p class="mb-0">Certifications</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="py-5" id="contact">
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-lg-6 text-center">
          <h2 class="section-title">Contact Us</h2>
          <p class="text-muted">Get in touch with our team for any questions or to schedule an appointment</p>
        </div>
      </div>
      
      <div class="row g-4 mt-4">
        <div class="col-lg-4">
          <div class="contact-info-box h-100">
            <div class="contact-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <h4>Our Location</h4>
            <p class="text-muted mb-0"> Jl. Raya Pd. Ungu Permai Blok Al 14 No.12, Bahagia, Kec. Babelan Kabupaten Bekasi, Jawa Barat 17610</p>
          </div>
        </div>
        
        <div class="col-lg-4">
          <div class="contact-info-box h-100">
            <div class="contact-icon">
              <i class="fas fa-phone-alt"></i>
            </div>
            <h4>Call Us</h4>
            <p class="text-muted mb-0">(021) 8873240<br>Mon-Sun: 7am-8pm</p>
          </div>
        </div>
        
        <div class="col-lg-4">
          <div class="contact-info-box h-100">
            <div class="contact-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <h4>Email Us</h4>
            <p class="text-muted mb-0">salasmotor.6704@gmail.com<br>mecca@gmail.com</p>
          </div>
        </div>
      </div>
      
      <div class="row mt-5">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <div class="card shadow-sm">
            <div class="card-body p-4">
              <h4 class="mb-4">Send Us a Message</h4>
              <form>
                <div class="mb-3">
                  <input type="text" class="form-control" placeholder="Your Name">
                </div>
                <div class="mb-3">
                  <input type="email" class="form-control" placeholder="Your Email">
                </div>
                <div class="mb-3">
                  <input type="text" class="form-control" placeholder="Phone Number">
                </div>
                <div class="mb-3">
                  <textarea class="form-control" rows="4" placeholder="Your Message"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
              </form>
            </div>
          </div>
        </div>
        
        <div class="col-lg-6">
          <div class="h-100">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.6322201440485!2d107.0098263!3d-6.1799572!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69897cd828a44f%3A0x48a29b0acc923c08!2sBENGKEL%20RESMI%20HONDA%20AHASS%20SALAS%20MOTOR%2006704!5e0!3m2!1sid!2sid!4v1743932443372!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="py-5" style="background-color: #5D87FF;">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <img src="../assets/images/logos/mecca03.png" alt="Mecca Auto Repair" width="110" class="mb-3">
          <p style="color: rgba(255,255,255,0.8);">Professional auto repair services with certified mechanics. We service all makes and models with top-quality parts.</p>
          <div class="d-flex gap-3 mt-4">
            <a href="#" style="color: white;"><i class="fab fa-facebook-f"></i></a>
            <a href="#" style="color: white;"><i class="fab fa-twitter"></i></a>
            <a href="#" style="color: white;"><i class="fab fa-instagram"></i></a>
            <a href="#" style="color: white;"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
        
        <div class="col-lg-2 col-md-4">
          <h5 class="mb-4" style="color: white;">Quick Links</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="#home" style="color: rgba(255,255,255,0.8); text-decoration: none;">Home</a></li>
            <li class="mb-2"><a href="#about" style="color: rgba(255,255,255,0.8); text-decoration: none;">About Us</a></li>
            <li class="mb-2"><a href="#services" style="color: rgba(255,255,255,0.8); text-decoration: none;">Services</a></li>
            <li class="mb-2"><a href="#contact" style="color: rgba(255,255,255,0.8); text-decoration: none;">Contact</a></li>
          </ul>
        </div>
        
        <div class="col-lg-3 col-md-4">
          <h5 class="mb-4" style="color: white;">Our Services</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Battery Service</a></li>
            <li class="mb-2"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Oil Change</a></li>
            <li class="mb-2"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Tire Service</a></li>
            <li class="mb-2"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Brake Repair</a></li>
            <li class="mb-2"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Cooling System Service</a></li>
            <li class="mb-2"><a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Engine Overhaul</a></li>
          </ul>
        </div>
        
        <div class="col-lg-3 col-md-4">
          <h5 class="mb-4" style="color: white;">Contact Info</h5>
          <ul class="list-unstyled">
            <li class="mb-3 d-flex align-items-start">
              <i class="fas fa-map-marker-alt me-2 mt-1" style="color: white;"></i>
              <span style="color: rgba(255,255,255,0.8);">Jl. Raya Pd. Ungu Permai Blok Al 14 No.12, Bahagia, Kec. Babelan Kabupaten Bekasi, Jawa Barat 17610</span>
            </li>
            <li class="mb-3 d-flex align-items-center">
              <i class="fas fa-phone-alt me-2" style="color: white;"></i>
              <span style="color: rgba(255,255,255,0.8);">(021) 8873240</span>
            </li>
            <li class="mb-3 d-flex align-items-center">
              <i class="fas fa-envelope me-2" style="color: white;"></i>
              <span style="color: rgba(255,255,255,0.8);">salasmotor.6704@gmail.com</span>
            </li>
            <li class="mb-3 d-flex align-items-center">
              <i class="fas fa-clock me-2" style="color: white;"></i>
              <span style="color: rgba(255,255,255,0.8);">Mon-Sun: 7am-8pm</span>
            </li>
          </ul>
        </div>
      </div>
      
      <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
      
      <div class="row">
        <div class="col-md-6 text-center text-md-start">
          <p class="mb-0" style="color: rgba(255,255,255,0.8);">&copy; <?php echo date('Y'); ?> Mecca Auto Repair. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
          <p class="mb-0" style="color: rgba(255,255,255,0.8);">Designed with by Mecca Team</p>
        </div>
      </div>
    </div>
  </footer>

  <!-- Back to Top Button -->
  <a href="#" class="back-to-top"><i class="fas fa-arrow-up"></i></a>

  <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Back to top button
    $(window).scroll(function() {
      if ($(this).scrollTop() > 300) {
        $('.back-to-top').addClass('active');
      } else {
        $('.back-to-top').removeClass('active');
      }
    });
    
    $('.back-to-top').click(function(e) {
      e.preventDefault();
      $('html, body').animate({scrollTop: 0}, 300);
    });
    
    // Smooth scrolling for navigation links
    $('a[href*="#"]').not('[href="#"]').not('[href="#0"]').click(function(event) {
      if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
        var target = $(this.hash);
        target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
        if (target.length) {
          event.preventDefault();
          $('html, body').animate({
            scrollTop: target.offset().top - 70
          }, 1000);
        }
      }
    });
  </script>
</body>
</html>