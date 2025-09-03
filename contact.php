<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Courier Contact Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <script src="./js/script.js"></script>
  <style>
    body {
  background: linear-gradient(135deg, #f0f2f5, #e5e9ec);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

/* Form Container */
.form-container {
  max-width: 700px;
  background: #ffffff;
  padding: 35px;
  border-radius: 14px;
  margin: 40px auto;
  box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
  color: #2e3e4e;
  animation: fadeInUp 0.8s ease;
}
.form-container h1 {
  color: #2e3e4e;
  font-weight: bold;
  margin-bottom: 25px;
}

/* Form Styles */
.form-label {
  font-weight: 600;
  color: #2e3e4e;
}
.form-control, .form-select {
  border-radius: 8px;
  padding: 10px;
  border: 1px solid #ccc;
  transition: all 0.3s ease-in-out;
}
.form-control:focus, .form-select:focus {
  border-color: #f39c12;
  box-shadow: 0 0 5px rgba(243, 156, 18, 0.7);
}

/* Button Styling */
.btn-primary {
  background: linear-gradient(90deg, #f39c12, #f1c40f);
  border: none;
  padding: 12px 25px;
  border-radius: 10px;
  font-weight: bold;
  transition: all 0.3s ease-in-out;
  color: #fff;
}
.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(243, 156, 18, 0.4);
}

/* Required Asterisk */
.required::after {
  content: " *";
  color: red;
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

/* Responsive Adjustments */
@media (max-width: 768px) {
  .form-container {
    padding: 25px;
  }
}

  </style>
</head>
<body>
    <?php include './includes/db.php'; ?>
   <?php include 'headers.php'; ?>


    <div class="header text-center my-5 py-5">
      <h1>Courier Service Contact Form</h1>
      <p>By filling this form you express your consent regarding anything .</p>
      <p>Reach Out Anytime-We're Here to Help! Contact Us Now!</p>
    </div>


  <div class="form-container mt-5 ">
    <h1 class="text-center ty-5" > Contact Us</h1>
  <!-- ✅ Contact Form -->
  <form action="contact.php" method="POST">
    <div class="row mb-3">
      <label class="form-label required">Name:</label>
      <div class="col">
        <input type="text" class="form-control" name="first_name" placeholder="First" required>
      </div>
      <div class="col">
        <input type="text" class="form-control" name="last_name" placeholder="Last" required>
      </div>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label required">Email address:</label>
      <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="mb-3">
      <label for="company" class="form-label required">Company or organization:</label>
      <input type="text" class="form-control" id="company" name="company" required>
    </div>

    <div class="mb-3">
      <label for="subject" class="form-label required">Subject:</label>
      <select class="form-select" name="subject" required>
        <option value="">Please select</option>
        <option>General Inquiry</option>
        <option>Shipment Issue</option>
        <option>Feedback</option>
        <option>Business Partnership</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="message" class="form-label required">Message:</label>
      <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary my-4">Send Message</button>
  </form>
</div>

</div>

<?php


// Run only if POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $firstName = htmlspecialchars(trim($_POST['first_name']));
    $lastName  = htmlspecialchars(trim($_POST['last_name']));
    $email     = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $company   = htmlspecialchars(trim($_POST['company']));
    $subject   = htmlspecialchars(trim($_POST['subject']));
    $message   = htmlspecialchars(trim($_POST['message']));

    // Basic validation
    if (!$firstName || !$lastName || !$email || !$company || !$subject || !$message) {
        echo "<h3 style='color:red; text-align:center;'>All fields are required.</h3>";
        exit;
    }

    // ✅ Save to database
    $stmt = $conn->prepare("INSERT INTO contact_messages (first_name, last_name, email, company, subject, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $firstName, $lastName, $email, $company, $subject, $message);

    if ($stmt->execute()) {
        // ✅ Prepare email
        $to = "yourcompany@example.com";  // ✅ change this
        $fullName = $firstName . ' ' . $lastName;
        $email_subject = "New Contact Form Submission - $subject";
        $email_body = <<<EOD
You have received a new contact form submission:

Name: $fullName
Email: $email
Company: $company
Subject: $subject

Message:
$message
EOD;

        $headers = "From: $email";

        if (mail($to, $email_subject, $email_body, $headers)) {
            echo "<h2 style='color:green; text-align:center;'>Thank you! Your message has been sent and saved successfully.</h2>";
        } else {
            echo "<h2 style='color:orange; text-align:center;'>Message saved, but email sending failed.</h2>";
        }
    } else {
        echo "<h3 style='color:red; text-align:center;'>Failed to save message. Please try again.</h3>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>

<?php include './includes/footer.php'; ?>

<script src="./js/script.js"></script>
</body>
</html>
