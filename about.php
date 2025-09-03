<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us | Bales Courier</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
   body{
  background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  padding: 0;
}

/* HEADER SECTION */
.header {
  background: linear-gradient(90deg, #2e3e4e, #34495e);
  color: #ffffff;
  text-align: center;
  padding: 70px 20px 20px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  border-bottom: 3px solid #f39c12;
}
.header h1 {
  font-size: 36px;
  color: #f39c12;
  font-weight: bold;
  animation: fadeInDown 1s ease;
}
.header p {
  color: #ecf0f1;
  font-size: 18px;
  margin-top: 10px;
  animation: fadeInUp 1s ease;
}

/* GENERAL HEADINGS */
h2 {
  color: #2c3e50;
  font-weight: bold;
}

/* ABOUT SECTION BOX */
.box {
  background: #ffffff;
  border-radius: 14px;
  margin: 50px auto;
  padding: 35px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
  transition: all 0.3s ease-in-out;
}
.box:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
}
.box p, .box ul {
  font-size: 17px;
  color: #2c3e50;
}

/* FEATURE SECTION */
.feature-section {
  background: linear-gradient(90deg, #2e3e4e, #34495e);
  padding: 80px 0;
}
.feature-card {
   background-color: #a9def9; 
  color: #2c3e50;
  padding: 35px 25px;
  border-radius: 12px;
  text-align: center;
  transition: transform 0.4s ease, box-shadow 0.4s ease;
  height: 100%;
  border: 1px solid #e0e0e0;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
}
.feature-card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
}
.feature-card i {
  font-size: 40px;
  margin-bottom: 15px;
  color: #f39c12;
}
.feature-card.highlight {
  background: #f39c12;
  color: #fff;
}
.feature-card.highlight i {
  color: #fff;
}
.feature-card h4 {
  margin-top: 10px;
  font-weight: 600;
}

/* MISSION SECTION */
.mission-section {
  background-color: #ffffff;
  padding: 60px 25px;
  border-radius: 12px;
  margin: 60px auto;
  width: 90%;
  max-width: 1000px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  text-align: center;
}
.mission-section h1 {
  color: #2c3e50;
  font-weight: bold;
  font-size: 28px;
}
.mission-section p {
  font-size: 17px;
  color: #2c3e50;
  margin-bottom: 12px;
}

/* THANK YOU BOX */
.about-box {
  background-color: #ffffff;
  color: #f39c12;
  font-size: 18px;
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

/* ICON LIST STYLING */
.box ul li i,
.mission-section i {
  color: #f39c12;
  margin-right: 8px;
}

/* ANIMATIONS */
@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-20px); }
  to   { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .header h1 {
    font-size: 26px;
  }
  .box, .mission-section {
    padding: 25px;
  }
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


  </style>
</head>
<body>

  <?php include 'headers.php'; ?>

  <div class="header">
    <h1>About Bales Courier</h1>
    <p>Reliable | Fast | Secure Courier Management System</p>
  </div>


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



  <!-- Features Section -->

  <section class="feature-section text-white">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="feature-card">
            <i class="fas fa-truck"></i>
            <h4>Fast Delivery</h4>
            <p>Efficient logistics network for speedy courier services.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card highlight">
            <i class="fas fa-map-marked-alt"></i>
            <h4>Live Tracking</h4>
            <p>Track your shipment status in real-time from pickup to delivery.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
            <i class="fas fa-headset"></i>
            <h4>24/7 Support</h4>
            <p>Dedicated customer service team to assist you anytime.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mission-section text-center">
    <div class="container">
      <h1>Our Mission</h1>
      <p><i class="fas fa-check-circle text-success"></i> To build trust through transparent, on-time, and secure delivery solutions.</p>
      <p><i class="fas fa-check-circle text-success"></i> To empower agents and users through a fully managed online dashboard.</p>
      <p><i class="fas fa-check-circle text-success"></i> To maintain customer happiness with every shipment we handle.</p>
    </div>

    <div class=" mt-5">

   <h1>Mission Statement</h1>
<p>At Bales Courier, our mission is to be the most trusted logistics partner in Pakistan. We aim to deliver excellence in every aspect of our service, ensuring that our customers receive their shipments on time, every time.</p>

<p>It is by delivering on this trust every single day, come rain or shine, over the past four decades that we have become the country’s logistics backbone delivering an array of services to businesses and consumers alike.</p>

<p>We now pledge to add greater value to our services through a blend of passion and new technologies aimed at enhancing productivity of our clients, whilst simplifying and enriching everyday lives of our consumers.</p>

<p>Additionally, we will extend our Air and Ground Logistics Services beyond borders opening new trade routes shaped by the emerging regional opportunities, to the benefit of Pakistan.</p>

<h1 class="mt-5">Vision</h1>
To become the logistics backbone of the country.

<div>
<h1 class="mt-5  align-items-start">Core Values</h1>
<p><i class="fas fa-check-circle text-success"></i> To love our customers and deliver quality </p>
<p><i class="fas fa-check-circle text-success"></i> Development of our employees in a merit-based culture</p>
<p><i class="fas fa-check-circle text-success"></i> To be a responsible corporate citizen</p>
<p><i class="fas fa-check-circle text-success"></i> Justice to all stakeholders</p>
<p><i class="fas fa-check-circle text-success"></i> Lawful in every respect</p>
<p><i class="fas fa-check-circle text-success"></i> A giving back culture</p>
<p><i class="fas fa-check-circle text-success"></i> Profitability through efficiency</p>
</div>

    </div>
  </section>


<section>
  <div class="row align-items-center   my-5 bg-light">
    <div class="col-md-6 py-5 pl-5 slide-in-left">
    <img src="./images/services3.jpg" alt="about us" class="img-fluid rounded">
    </div>
    <div class="col-md-6 py-5 pr-5 slide-in-right">
    <p>
        We are proud to be the logistics backbone of Pakistan, delivering trust and excellence for over 40 years. Our commitment to innovation and customer satisfaction drives us to continuously improve our services and expand our reach.
      </p>
    <p>
        Join us on our journey as we connect people and businesses, making logistics easier and more reliable than ever before. Thank you for choosing Bales Courier — Where Speed Meets Trust!
      </p>
      </div>
  </div>
</section>




  <div class="about-box my-5">
    <p><em>Thank you for choosing Bales Courier — Where Speed Meets Trust!</em></p>
  </div>

  <?php include 'includes/footer.php'; ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>
</body>
</html>
