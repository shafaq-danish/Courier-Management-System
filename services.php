<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
  body {
  background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  padding: 0;
}

/* Header Section */
.header {
  background: linear-gradient(90deg, #2e3e4e, #34495e);
  padding: 60px 20px 30px;
  text-align: center;
  color: #ffffff;
  border-bottom: 3px solid #f39c12;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}
.header h1 {
  color: #f39c12;
  font-weight: bold;
  font-size: 32px;
  animation: fadeInDown 1s ease;
}
.header p {
  font-size: 18px;
  color: #ecf0f1;
  animation: fadeInUp 1s ease;
}

/* Cards Section */
.card {
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.3s ease-in-out;
  background-color: #ffffff;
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
.card-title {
  color: #2e3e4e;
  font-weight: bold;
}

/* Section Container */
.service-box {
  background: #ffffff;
  margin: 50px auto;
  padding: 30px;
  border-radius: 14px;
  width: 90%;
  max-width: 1200px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.07);
  transition: 0.3s ease;
}
.service-box:hover {
  box-shadow: 0 14px 30px rgba(0, 0, 0, 0.1);
}
.service-box ul {
  font-size: 17px;
  color: #2c3e50;
  line-height: 1.8;
}
.service-box li i {
  color: #f39c12;
  margin-right: 8px;
}

/* Contact Section */
.contact-box {
  background: #ffffff;
  margin: 30px auto;
  padding: 25px;
  width: 90%;
  max-width: 600px;
  border-radius: 12px;
  text-align: center;
  color: #2e3e50; 
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  transition: 0.3s ease;
}
.contact-box:hover {
  transform: scale(1.02);
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
}

/* Responsive Card Column */
@media (max-width: 768px) {
  .col-4 {
    flex: 0 0 100%;
    max-width: 100%;
  }
}

/* Animations */
@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-20px); }
  to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}


  
  </style>
</head>
<body>
<!-- Include header -->
<?php include 'headers.php'; ?>
<!-- Services Section -->

    <section class="header text-center my-5 pt-5">
    <div>
      <h1 class="text-center">Welcome to Our Courier Service</h1>
      <p>Your trusted partner for fast and reliable deliveries across the country!</p>
      <p class="text-center">Explore our wide range of courier and logistics services designed to meet your needs.</p>
    </div>
      </section>

      <div class="container service-box mt-5">
  <div class="row justify-content-center">
    <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center mb-4">
      <div class="card" style="width: 18rem;">
        <img src="./images/services.jpg" class="card-img-top" alt="Track Shipping">
        <div class="card-body">
          <h5 class="card-title">Track Shipping</h5>
          <p class="card-text">We offer worldwide shipping solutions with competitive rates and fast delivery times.</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center mb-4">
      <div class="card" style="width: 18rem;">
        <img src="./images/slide2.jpg" class="card-img-top" alt="Express Delivery">
        <div class="card-body">
          <h5 class="card-title">Express Delivery</h5>
          <p class="card-text"> Our mission is to making shipping easy and accessible for everyone. </p>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center mb-4">
      <div class="card" style="width: 18rem;">
        <img src="./images/COD.jpg" class="card-img-top" alt="Same Day Delivery">
        <div class="card-body">
          <h5 class="card-title">Cash On Delivery</h5>
          <p class="card-text"> We offer Cash on Delivery (COD) as a payment option for online purchases.</p>
        </div>
      </div>
    </div>
  </div>
</div>

    <section class="header  my-5">
    <div>
      <h1 class="text-center my-4">Features</h1>
       <p class="text-center">Bales Cargo is designed to make deliveries simple, transparent, and stress-free for your customers..</p>
    
    </div>
      </section>
      

       <div class="container service-box">
      <div class="row  mt-5">
        <div class="col-md-6 col-md-6 col-12">
          <img src="./images/slide4.jpg" class="img-fluid rounded" alt="About Us Image">
        </div>
         <div class="col-md-6 col-md-6 col-12 my-5">
          <h3>Why Choose Bales Cargo?</h3>
          <p>Empower your business with benefits that drive success.</p>
          <p> Exceed Customer Expectations Every Step of the Way.</p>
          <ul class="list-unstyled">
            <li><i class="fas fa-check-circle text-success"></i> Real-time tracking for accurate delivery update.</li>
            <li><i class="fas fa-check-circle text-success"></i> Flexible delivery rescheduling for convenience.</li>
            <li><i class="fas fa-check-circle text-success"></i> Proof of Delivery (POD) ensures transparency. .</li>
            <li><i class="fas fa-check-circle text-success"></i> WhatsApp Ordering for quick and easy communication. </li>
          </ul>
        
    </div>
        </div> 
      </div>
    

  <section class="header  my-5">
  <div >
    <h1 class="text-center">Courier Services We Offer</h1>
  </div>
  </section>
    <div class="service-box text-center">
        <img src="./images/srvices.jpg" alt="Our Services" style="width:100%; border-radius:10px; margin-top:15px; height:70vh;">
        <ul class="list-unstyled mt-4 text-center">
            <li>📦 Local Parcel Delivery</li>
            <li>✈️ Nationwide Express Shipping</li>
            <li>🧾 Real-time Tracking System</li>
            <li>🏢 Pickup & Drop-off Points</li>
            <li>🔒 Secure Handling of Sensitive Packages</li>
        </ul>
    </div>
</body>
</html>

<section class="header  my-5">
<div >
  <h1 class="text-center">Contact Us</h1>
  <p class="text-center">For inquiries, support, or feedback, reach out to us anytime!</p>

</section>
    <div class="contact-box">
        <p><strong>Email:</strong> support@couriersite.com</p>
        <p><strong>Phone:</strong> +92 300 4510131</p>
        <p><strong>Address:</strong> Main Road, Karachi, Pakistan</p>
    </div>



   <?php include 'includes/footer.php'; ?>
</body>
</html>