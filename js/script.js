document.querySelector("form").addEventListener("submit", function (e) {
  const first = document.querySelector('[name="first_name"]').value.trim();
  const last = document.querySelector('[name="last_name"]').value.trim();
  const email = document.querySelector('[name="email"]').value.trim();
  const company = document.querySelector('[name="company"]').value.trim();
  const subject = document.querySelector('[name="subject"]').value.trim();
  const message = document.querySelector('[name="message"]').value.trim();

  const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

  if (first.length < 2) {
    alert("❌ Please enter a valid First Name.");
    e.preventDefault();
    return;
  }

  if (last.length < 2) {
    alert("❌ Please enter a valid Last Name.");
    e.preventDefault();
    return;
  }

  if (!emailPattern.test(email)) {
    alert("❌ Please enter a valid Email Address.");
    e.preventDefault();
    return;
  }

  if (company.length < 2) {
    alert("❌ Please enter your Company or Organization.");
    e.preventDefault();
    return;
  }

  if (subject === "") {
    alert("❌ Please select a Subject.");
    e.preventDefault();
    return;
  }

  if (message.length < 10) {
    alert("❌ Message must be at least 10 characters.");
    e.preventDefault();
    return;
  }
});
