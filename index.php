<?php 
include './includes/db.php';
include 'headers.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bales Cargo | Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <link rel="stylesheet" href="./css/style.css">
  <!-- Bootstrap + Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
  
@import url('https://fonts.googleapis.com/css2?family=My+Soul&display=swap');
    body {
      background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
    }
    html {
  scroll-behavior: smooth;
}


    /* Consistent page header styling */
    .page-header {
      background: linear-gradient(90deg, #2e3e4e, #34495e);
      /* padding: 60px 20px 40px; */
      text-align: center;
      color: #ffffff;
      border-bottom: 3px solid #f39c12;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .page-header h1 {
      font-size: 32px;
      color: #f39c12;
      /* font-weight: bold; */
      animation: fadeInDown 1s ease-in-out;
      
  font-family: "My Soul", cursive;
  font-weight: 600;
  font-style: normal;


    }

    .page-header p {
      font-size: 18px;
      color: #ecf0f1;
      animation: fadeInUp 1s ease-in-out;
    }
    /* track */
    .track-box {
      background: linear-gradient(90deg, #2e3e4e, #34495e);
      padding: 10px 10px 5px;
      text-align: center;
      border-bottom: 4px solid #f39c12;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .track-box h3 {
      color: #f39c12;
      margin-bottom: 10px;
      animation: fadeInDown 1s ease;
    }

    .container-box {
      background: #fff;
      border-radius: 16px;
      padding: 40px 30px;
      max-width: 950px;
      margin: 40px auto; 
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      animation: fadeInUp 0.5s ease;
    }

    .track-form {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-bottom: 5px;
    }

    .track-form input[type="text"] {
      padding: 12px 14px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    .btn {
      padding: 10px 18px;
      border-radius: 8px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 14px;
    }

    .btn i {
      margin-right: 6px;
    }

    .btn-track {
      background: linear-gradient(to right, #f6c90e, #f39c12);
       color: #fff !important; 
      box-shadow: 0 4px 10px rgba(243, 156, 18, 0.3) !important;
      font-size: 18px !important;
    }

    .btn-track:hover {
      background: linear-gradient(to right, #f1b105, #e67e22);
      box-shadow: 0 6px 16px rgba(243, 156, 18, 0.45);
      color: black !important;
    }

    .btn-secondary, .btn-outline-dark {
      background-color: #2e3e4e;
      color: white;
      margin-top: 20px;
      border: none;
    }

    .btn-outline-dark:hover {
      background-color: #1c2833;
    }

    .btn-danger {
      background-color: #e74c3c;
      color: white;
    }

    .btn-danger:hover {
      background-color: #c0392b;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 25px;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background: #f39c12;
      color: white;
    }

    tr:hover {
      background-color: #f9f9f9;
    }

    .back-links {
      margin-top: 30px;
      text-align: center;
    }

    .alert-msg {
      text-align: center;
      color: red;
      margin-top: 20px;
      font-weight: bold;
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
      .track-form input,
      .btn {
        width: 100%;
      }

      table, thead, tbody, th, td, tr {
        font-size: 14px;
      }
    }

    /* Carousel */
    .carousel-item img {
      height: 500px;
      object-fit: cover;
    }

    .carousel-caption {
      background: rgba(0, 0, 0, 0.5);
      padding: 20px;
      border-radius: 8px;
      opacity: 0.7;
    }

    /* Sections */
    .service-box, .contact-box {
      background: #ffffff;
      border-radius: 14px;
       margin: 50px auto;
      padding: 35px;
       width: 90%; 
      max-width: 1100px; 
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }
    .box {
    background: #ffffff;
      border-radius: 14px;
       margin: 50px auto;
      padding: 35px;
      /* width: 90%; */
      /* max-width: 1100px;  */
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .box:hover, .service-box:hover, .contact-box:hover {
      box-shadow: 0 14px 30px rgba(0, 0, 0, 0.1);
    }

      .btn-orange {
  background: linear-gradient(90deg, #f39c12, #f1c40f);
  color: #fff;
  border: none;
  padding: 12px 25px;
  border-radius: 10px;
  font-weight: bold;
  font-size: 16px;
  transition: all 0.4s ease-in-out;
  box-shadow: 0 4px 10px rgba(243, 156, 18, 0.3);
}

.btn-orange:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 16px rgba(243, 156, 18, 0.45);
  background: linear-gradient(90deg, #f1c40f, #f39c12);
}


    .card {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease-in-out;
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .card-img-top {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    ul {
      list-style: none;
      padding-left: 0;
    }

    li i {
      color: #f39c12;
      margin-right: 10px;
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
      .col-4 {
        flex: 0 0 100%;
        max-width: 100%;
      }
    }

       .accordion-button {
  background: #f0f2f5;
  font-weight: bold;
  color: #2e3e4e;
  transition: background-color 0.3s ease;
}
.accordion-button:hover {
  background: #e2e6ea;
}
.accordion-button:not(.collapsed) {
  background: linear-gradient(90deg, #f39c12, #f1c40f);
  color: white;
}
.accordion-body {
  background: #ffffff;
  color: #2e3e4e;
  border-top: 1px solid #ddd;
}
.accordion-item {
  border: none;
  margin-bottom: 15px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
  border-radius: 8px;
  overflow: hidden;
}
@keyframes slideInLeft {
  0% {
    opacity: 0;
    transform: translateX(-100px);
  }
  100% {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes slideInRight {
  0% {
    opacity: 0;
    transform: translateX(100px);
  }
  100% {
    opacity: 1;
    transform: translateX(0);
  }
}

.slide-in-left {
  animation: slideInLeft 1s ease-out forwards;
}

.slide-in-right {
  animation: slideInRight 1s ease-out forwards;
}
.slide-in-left {
  animation-delay: 0.2s;
  animation-fill-mode: both;
}
.slide-in-right {
  animation-delay: 0.4s;
  animation-fill-mode: both;
}



/* about section */
/* Animation keyframes */
@keyframes slideInLeft {
  from {
    transform: translateX(-100px);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

@keyframes slideInRight {
  from {
    transform: translateX(100px);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

/* Initial hidden state */
.slide-in-left, .slide-in-right {
  opacity: 0;
  transition: all 0.6s ease-out;
}

/* Active state triggers animation */
.slide-in-left.animate {
  animation: slideInLeft 1s ease forwards;
}

.slide-in-right.animate {
  animation: slideInRight 1s ease forwards;
}




/* Initial Hidden State */
.animate-top,
.animate-bottom {
  opacity: 0;
  transform: translateY(60px);
  transition: all 0.8s ease-out;
}

/* Slide from Top */
.animate-top.show {
  opacity: 1;
  transform: translateY(0);
}

/* Slide from Bottom */
.animate-bottom.show {
  opacity: 1;
  transform: translateY(0);
}
/* THANK YOU BOX */
.about-box {
  background-color: #ffffff;
   /* color: linear-gradient(90deg, #2e3e4e, #34495e); */
  color: linear-gradient(90deg, #f1c40f, #f39c12);
  font-size: 22px;
  font-weight: 500;
  margin: 30px auto;
  padding: 25px;
  width: 90%;
  max-width: 600px;
  text-align: center;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
}
.about-box:hover {
  transform: scale(1.02);
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}


  </style>
</head>
<body>

<!-- Hero Section Heading -->
<div class="page-header mt-4 pt-5 pb-0">
  <h1 class="fs-1">Welcome to Bales Cargo</h1>
  <p>Your trusted courier & logistics partner</p>

    <marquee behavior="scroll" direction="left" scrollamount="6">
    <img src="./images/truckm.png" width="60" height="30" alt="Truck Icon">
    Fast Delivery • Affordable Shipping • Real-time Tracking • 24/7 Support
    <!-- <img src="./images/truckm.png" width="60" height="30" alt="Truck Icon"> -->
  </marquee>
</div>



<!-- Carousel -->
<div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="./images/slide1.jpg" class="d-block w-100" alt="Fast Delivery">
      <div class="carousel-caption d-none d-md-block text-white">
        <h5>Fast & Reliable Courier Services</h5>
        <p>Delivering your packages safely and on time worldwide.</p>
        <a href="./user/track.php" class="btn btn-orange mt-2">Track Your Courier</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="./images/courier5.jpg" class="d-block w-100" alt="Global Reach">
      <div class="carousel-caption d-none d-md-block text-white">
        <h5>Global Shipping Network</h5>
        <p>Connecting you to 150+ countries seamlessly.</p>
        <a href="services.php" class="btn btn-orange mt-2">Our Services</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="./images/slide6.jpg" class="d-block w-100" alt="24/7 Support">
      <div class="carousel-caption d-none d-md-block text-white">
        <h5>24/7 Customer Support</h5>
        <p>Always available for your queries and support.</p>
        <a href="contact.php" class="btn btn-orange mt-2">Contact Us</a>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
    </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span> 
    <span class="visually-hidden">Next</span>
  </button>
</div>


<?php
$consignment = "";
$data = null;
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $consignment = trim($_POST['consignment']);

    $sql = "SELECT * FROM couriers WHERE consignment_no = '$consignment'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $data = mysqli_fetch_assoc($result);
        // ✅ No session, no user check — anyone can track
    } else {
        $message = "❌ No shipment found for consignment number: <strong>" . htmlspecialchars($consignment) . "</strong>";
    }
}
?>

<div class="container-box">
  <div class="track-box">
  <h3><i class="fas fa-search-location"></i> Track Your Shipment</h3>
</div>
  
  <form method="POST" class="track-form mt-5">
    <label for="consignment">Enter Consignment Number:</label>
    <input type="text" id="consignment" name="consignment" required value="<?= htmlspecialchars($consignment) ?>">
    <input type="submit" value="Track" class="btn btn-track mt-2">
  </form>

  <?php if ($message): ?>
    <p class="alert-msg"><?= $message ?></p>
  <?php endif; ?>

  <?php if ($data): ?>
    <table class="table table-bordered">
      <tr>
        <th>Consignment No</th><td><?= htmlspecialchars($data['consignment_no']) ?></td>
        <th>Status</th>
        <td><?= $data['status'] ? ucfirst($data['status']) : "<em style='color:gray;'>Unknown</em>" ?></td>
      </tr>
      <tr>
        <th>Sender Name</th><td><?= htmlspecialchars($data['sender_name']) ?></td>
        <th>Sender Address</th><td><?= htmlspecialchars($data['sender_address']) ?></td>
      </tr>
      <tr>
        <th>Receiver Name</th><td><?= htmlspecialchars($data['receiver_name']) ?></td>
        <th>Receiver Address</th><td><?= htmlspecialchars($data['receiver_address']) ?></td>
      </tr>
      <tr>
        <th>Origin City</th><td><?= htmlspecialchars($data['origin_city']) ?></td>
        <th>Destination City</th><td><?= htmlspecialchars($data['destination_city']) ?></td>
      </tr>
      <tr>
        <th>Booking Date</th><td><?= htmlspecialchars($data['booking_date']) ?></td>
        <th>Delivery Date</th><td><?= htmlspecialchars($data['delivery_date']) ?></td>
      </tr>
    </table>

    <div class="text-center">
      <a href="" class="btn btn-orange mt-3">
        <i class="fa-solid fa-house"></i> Reset
      </a>
    </div>
  <?php endif; ?>

  
</div>

<!-- about section -->
<section class="box px-5">
  <div class="row align-items-center">
    <div class="col-md-6 px-5 slide-in-left">
      <h2 class="px-2">Who We Are</h2>
      <p class="px-2">
        Bales Courier is a tech-enabled logistics company providing fast and secure delivery solutions across Pakistan and globally. With a mission to connect people and businesses, we offer real-time tracking, door-to-door service, and 24/7 support.
      </p>
    </div>
    <div class="col-md-6 text-center slide-in-right">
      <img src="./images/about1.jpg" alt="Courier Team" class="img-fluid rounded">
    </div>
  </div>

  <div class="row align-items-center mt-5 px-5">
    <div class="col-md-6 slide-in-left">
      <img src="./images/slide5.jpg" alt="Logistics Delivery" class="img-fluid rounded">
    </div>
    <div class="col-md-6 px-5 slide-in-right">
      <h2>What We Offer</h2>
      <ul class="list-unstyled">
        <li><i class="fas fa-check-circle text-success me-2"></i> Nationwide & International Delivery</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Affordable Pricing & Fast Service</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Real-Time Tracking & Notifications</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Dedicated Agent & User Dashboards</li>
      </ul>
    </div>
  </div>

  <div class="row my-5 align-items-center mx-5">
    <div class="col-md-6 py-5 slide-in-left">
      <p>
        Our propensity to get the most out of modern technologies does not only help us to develop tailor-made products and services, it allows us to maintain industry-transforming standards which become the benchmarks that others aspire to achieve. We reaffirm our commitment to doing better for our customers everyday by providing exciting new possibilities and to continue to be your first choice. Today, tomorrow, always.
      </p>
    </div>
    <div class="col-md-6 py-5 slide-in-right">
      <img src="./images/courier4.jpg" alt="Courier Service" class="img-fluid rounded">
    </div>
  </div>
</section>


<!-- services -->
<div class="container">
  <div class="row justify-content-center ">
    
    <div class="col-12 col-md-4 px-5 py-3">
      <div class="card">
        <img src="./images/services.jpg" class="card-img-top" alt="Track Shipping">
        <div class="card-body">
          <h5 class="card-title">Track Shipping</h5>
          <p class="card-text">We offer worldwide shipping solutions with competitive rates and fast delivery times.</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4 px-5 py-3">
      <div class="card">
        <img src="./images/slide2.jpg" class="card-img-top" alt="Express Delivery">
        <div class="card-body">
          <h5 class="card-title">Express Delivery</h5>
          <p class="card-text">Our mission is to making shipping easy, friendly and accessible for everyone.</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4 px-5 py-3">
      <div class="card">
        <img src="./images/COD.jpg" class="card-img-top" alt="Cash On Delivery">
        <div class="card-body">
          <h5 class="card-title">Cash On Delivery</h5>
          <p class="card-text">We offer Cash on Delivery (COD) as a payment option for online purchases.</p>
        </div>
      </div>
    </div>

  </div>
</div>









<!-- Features -->

  <div class="row my-5 px-5 bg-light">
    <div class="col-md-6 slide-in-left px-5">
      <img src="./images/slide4.jpg" class="img-fluid rounded py-5" alt="Why Choose Us">
    </div>
    <div class="col-md-6 mt-5 slide-in-right px-5">
      <h3 class="mt-5">Why Choose Bales Cargo?</h3>
      <p>Empowering your business with reliable logistics solutions.</p>
      <ul>
        <li><i class="fas fa-check-circle"></i> Real-time tracking updates</li>
        <li><i class="fas fa-check-circle"></i> Delivery rescheduling</li>
        <li><i class="fas fa-check-circle"></i> Proof of Delivery (POD)</li>
        <li><i class="fas fa-check-circle"></i> WhatsApp Ordering</li>
      </ul>
      <a href="services.php" class="btn btn-orange">View All Services</a>
    </div>
  </div>

<div class="container">
  <div class="row ">
    <div class="col-md-6 mx-0 px-0 ">
<!-- Contact Section -->
<section class="container-box contact-box text-center my-4 animate-top" style="background-color: lightblue;">
   <div class="track-box mb-4 ">
  <h3>Contact Us Form</h3>
  </div>
  <img src="./images/contact.png" alt="contact us" class="img-fluid rounded mb-4">
  <p>Feel Free to Contact Us... </p>
  <a href="contact.php" class="btn btn-orange">Click Here & Get in Touch</a>
</section>
  </div>


   <div class="col-md-6 mx-0 px-0 " >   
<!-- FAQS Section -->
 <section class="container-box my-4 contact-box pb-4 animate-bottom" style="background-color: pink;">
   <div class="track-box mb-4 ">
  <h3 class="text-center">Frequently Asked Questions</h3>
  </div>

  <div class="accordion" id="faqAccordion">

    <!-- Question 1 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingOne">
        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
          What is Bales Courier?
        </button>
      </h2>
      <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
           data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Bales Courier is a modern courier and logistics solution offering tracking, express delivery, and secure shipment services across Pakistan and globally.
        </div>
      </div>
    </div>

    <!-- Question 2 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
          Who can use Bales Courier?
        </button>
      </h2>
      <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
           data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Our services are open to individuals, businesses, and eCommerce partners who need fast and reliable delivery solutions.
        </div>
      </div>
    </div>

    <!-- Question 3 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingThree">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
          Does Bales Courier support international shipping?
        </button>
      </h2>
      <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
           data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Yes, we support both local and international courier deliveries with real-time tracking and timely updates.
        </div>
      </div>
    </div>

  </div>
</section>
  </div>

  </div>
</div>


 <div class="about-box my-5">
    <p><em>Thank you for choosing Bales Courier — Where Speed Meets Trust!</em></p>
  </div>








<script>
  // Wait for DOM to load
  document.addEventListener("DOMContentLoaded", function () {
    const elements = document.querySelectorAll('.slide-in-left, .slide-in-right');

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animate');
        } else {
          entry.target.classList.remove('animate'); // allows re-animation when scrolls back
        }
      });
    }, {
      threshold: 0.2 // Trigger when 20% visible
    });

    elements.forEach(el => observer.observe(el));
  });
</script>






<script>
  function animateOnScroll() {
    const elements = document.querySelectorAll('.animate-top, .animate-bottom');

    elements.forEach(el => {
      const rect = el.getBoundingClientRect();
      const isVisible = rect.top < window.innerHeight - 100;

      if (isVisible) {
        el.classList.add('show');
      } else {
        el.classList.remove('show'); // So it re-animates on scroll again
      }
    });
  }

  // Run on scroll and on load
  window.addEventListener('scroll', animateOnScroll);
  window.addEventListener('load', animateOnScroll);
</script>



<?php include './includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
