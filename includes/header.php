<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>

/* NAVBAR LINK STYLING */
.navbar-nav .nav-link {
  margin: 0 12px;
  color: #ffffff !important;
  position: relative;
  transition: all 0.3s ease;
  font-weight: 500;
  
}

.navbar-nav .nav-link::before {
  content: "";
  position: absolute;
  left: 0;
  bottom: 0;
  width: 0%;
  height: 3px;
  background: linear-gradient(to right, #f39c12, #f39c12);
  transition: all 0.3s ease;
  border-radius: 2px;
}

.navbar-nav .nav-link:hover::before {
  width: 100%;
}

.navbar-nav .nav-link:hover {
  color: #f39c12 !important;
  transform: translateY(-2px);
}
/* DROPDOWN MENU CUSTOMIZATION */
.dropdown-menu {
  background-color: #2e3e4e;
  border-radius: 8px;
  border: none;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  padding: 10px 0;
}

.dropdown-item {
  color: #ffffff;
  padding: 10px 20px;
  transition: all 0.3s ease;
}

.dropdown-item:hover {
  background: linear-gradient(90deg, #f39c12, #f1c40f);
  color: #fff;
}


/* MAKE NAVBAR BACKGROUND MATCH THEME */
.navbar {
  background: linear-gradient(90deg, #2e3e4e, #34495e);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

/* STYLING FOR SEARCH FIELD */
.navbar .form-control {
  border-radius: 50px;
  padding-left: 15px;
  border: 1px solid #ccc;
  transition: box-shadow 0.3s ease;
}

.navbar .form-control:focus {
  box-shadow: 0 0 5px #f39c12;
  border-color: #f39c12;
}

/* SEARCH BUTTON */
.navbar .btn-outline-success {
  border-radius: 50px;
  border-color: #f39c12;
  color: #f39c12;
  transition: all 0.3s ease;
}

.navbar .btn-outline-success:hover {
  background: linear-gradient(90deg, #f39c12, #f1c40f);
  color: #fff;
  border-color: transparent;
}
</style>
    
</head>
<body>
    
<nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">
  <div class="container-fluid">

    <!-- <img src="../images/bales-cargo.png" alt="logo" style="width: 100px; height: auto;" > -->
     <!-- <a class="navbar-brand" href="#"></a> -->
     <img src="../images/bales-cargo.png" alt="cargo" style="width: 100px; height: auto; margin-left: 10px;"> 

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <!-- <ul class="navbar-nav me-auto mb-2 mb-lg-0"> -->
        <!-- <ul class="navbar-nav mx-auto mb-2 mb-lg-0 justify-content-center"> -->

        <ul class="navbar-nav mb-2 mb-lg-0 w-100 justify-content-lg-center text-center">

        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/project_CMS/index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/project_CMS/about.php">About Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/project_CMS/services.php">Our Services</a>
        </li>
        <!-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="services.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Our Services
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Track Shipment</a></li>
            <li><a class="dropdown-item" href="#">Offer Sales</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">COD</a></li>
          </ul>
        </li> -->
        <li class="nav-item">
          <a class="nav-link" href="/project_CMS/contact.php">Contact Us</a>
        </li>
      </ul>
      <!-- <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/> -->
        <!-- <button class="btn btn-outline-success" type="submit">Search</button> -->
         
          <!-- ✅ Login Button with link -->
         <a href="./login.php" class="btn btn-outline-success">Login </a>
        
      </form>
    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</body>
</html>