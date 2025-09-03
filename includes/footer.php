<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
  
  .footer-link {
    color: #ccc;
    text-decoration: none;
    display: block;
    margin: 6px 0;
    font-size: 14px;
    transition: all 0.3s ease;
  }

  .footer-link:hover {
    color: #f39c12;
    transform: translateX(4px);
  }

  .footer-icon {
    color: #ccc;
    font-size: 18px;
    margin-right: 10px;
    transition: all 0.3s ease;
  }

  .footer-icon:hover {
    color: #f39c12;
    transform: scale(1.2);
  }

  .btn-warning {
    background: linear-gradient(to right, #f39c12, #f1c40f);
    color: #fff;
    border: none;
  }

  .btn-warning:hover {
    background: linear-gradient(to right, #f1c40f, #f39c12);
    color: white;
  }

  #topBtn {
    display: none;
    position: fixed;
    bottom: 40px;
    right: 30px;
    z-index: 99;
    background: linear-gradient(to right, #f39c12, #f1c40f);
    color: white;
    border: none;
    padding: 12px 16px;
    border-radius: 50%;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
  }

  #topBtn:hover {
    transform: scale(1.1);
    background: linear-gradient(to right, #f1c40f, #f39c12);
  }
</style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  
<!-- footer.php -->
<footer style="background-color: #1a1a1a; color: #ccc; padding: 50px 0;">
  <div class="container-fluid">
    <div class="row">

      <!-- Column 1: Logo & Help -->
      <div class="col-lg-3 col-md-6 col-12 mb-4">
        <h4 style="color: #fff;">🚀 YourCourier</h4>
        <p style="color: #00d4ff;">We're Here to Help</p>
        <p style="font-size: 14px;">Need assistance? Reach out to us anytime.</p>
        <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" width="40"></a>
      </div>

      <!-- Column 2: Navigation Links -->
      <div class="col-lg-3 col-md-6 col-12 mb-4">
        <h5 class="text-white mb-3">Our Navigation</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="footer-link">Home</a></li>
          <li><a href="#" class="footer-link">Features</a></li>
          <li><a href="#" class="footer-link">Pricing</a></li>
          <li><a href="#" class="footer-link">Demo Request</a></li>
          <li><a href="#" class="footer-link">Live Session</a></li>
          <li><a href="#" class="footer-link">Contact Us</a></li>
        </ul>
      </div>

      <!-- Column 3: Contact Details -->
      <div class="col-lg-3 col-md-6 col-12 mb-4">
        <h5 class="text-white mb-3">Contact Details</h5>
        <p><i class="fas fa-phone footer-icon"></i> +92 300 4510131</p>
        <p><i class="fas fa-envelope footer-icon"></i> <a href="mailto:info@yourcourier.com" class="footer-link">info@yourcourier.com</a></p>
        <p><i class="fas fa-comments footer-icon"></i> Live Chat: Available 24/7</p>
      </div>

      <!-- Column 4: Newsletter + Social -->
      <div class="col-lg-3 col-md-6 col-12 mb-4">
        <h5 class="text-white mb-3">Newsletter</h5>
        <p>Signup for our latest news & articles.</p>
        <form class="d-flex mb-3">
          <input type="email" class="form-control me-2" placeholder="Email Address*" />
          <button class="btn btn-warning" type="submit">➤</button>
        </form>
        <div class="social-icons">
          <a href="#" class="footer-icon"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="footer-icon"><i class="fab fa-whatsapp"></i></a>
          <a href="#" class="footer-icon"><i class="fab fa-instagram"></i></a>
          <a href="#" class="footer-icon"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="footer-icon"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

    </div>

    <hr style="border-top: 1px solid #444;">
    <p class="text-center text-muted mt-3 mb-0">© <?= date('Y') ?> YourCourier. All Rights Reserved. - Powered by IT Vision Pvt. Ltd.</p>
  </div>

  <!-- FontAwesome -->
  <script src="https://kit.fontawesome.com/a2d9d5c52b.js" crossorigin="anonymous"></script>

</footer>

<!-- Back to Top -->
<button onclick="scrollToTop()" id="topBtn" title="Back to Top">↑</button>

<script>
  function scrollToTop() {
    window.scrollTo({ top: 0, behavior: "smooth" });
  }
  window.onscroll = () => {
    document.getElementById("topBtn").style.display =
      window.scrollY > 100 ? "block" : "none";
  };
</script>


</body>
</html>

